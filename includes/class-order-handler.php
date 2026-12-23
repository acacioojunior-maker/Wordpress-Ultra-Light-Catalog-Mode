<?php

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Confiar_Catalog_Order_Handler' ) ) {
	class Confiar_Catalog_Order_Handler {
		const RATE_LIMIT_MAX    = 10;
		const RATE_LIMIT_WINDOW = 600; // 10 minutes.

		private static $instance = null;

		public static function get_instance() {
			if ( null === self::$instance ) {
				self::$instance = new self();
			}
			return self::$instance;
		}

		private function __construct() {
			add_action( 'wp_ajax_confiar_submit_quote', array( $this, 'handle_quote_submission' ) );
			add_action( 'wp_ajax_nopriv_confiar_submit_quote', array( $this, 'handle_quote_submission' ) );
		}

		public function handle_quote_submission() {
			// Verify nonce
			if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'confiar_quote_nonce' ) ) {
				wp_send_json_error( array( 'message' => __( 'Invalid security check.', 'confiar-catalog-mode' ) ) );
			}

			// Get and validate form data
			$customer_name  = isset( $_POST['customer_name'] ) ? sanitize_text_field( wp_unslash( $_POST['customer_name'] ) ) : '';
			$customer_email = isset( $_POST['customer_email'] ) ? sanitize_email( wp_unslash( $_POST['customer_email'] ) ) : '';
			$customer_phone        = isset( $_POST['customer_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['customer_phone'] ) ) : '';
			$customer_cnpj         = isset( $_POST['customer_cnpj'] ) ? sanitize_text_field( wp_unslash( $_POST['customer_cnpj'] ) ) : '';
			$customer_cep          = isset( $_POST['customer_cep'] ) ? sanitize_text_field( wp_unslash( $_POST['customer_cep'] ) ) : '';
			$customer_city         = isset( $_POST['customer_city'] ) ? sanitize_text_field( wp_unslash( $_POST['customer_city'] ) ) : '';
			$customer_state        = isset( $_POST['customer_state'] ) ? sanitize_text_field( wp_unslash( $_POST['customer_state'] ) ) : '';
			$customer_neighborhood = isset( $_POST['customer_neighborhood'] ) ? sanitize_text_field( wp_unslash( $_POST['customer_neighborhood'] ) ) : '';
			$customer_address      = isset( $_POST['customer_address'] ) ? sanitize_text_field( wp_unslash( $_POST['customer_address'] ) ) : '';
			$customer_company      = isset( $_POST['customer_company'] ) ? sanitize_text_field( wp_unslash( $_POST['customer_company'] ) ) : '';
			$product_id     = isset( $_POST['product_id'] ) ? absint( wp_unslash( $_POST['product_id'] ) ) : 0;
			$quantity       = isset( $_POST['quantity'] ) ? absint( wp_unslash( $_POST['quantity'] ) ) : 1;
			$message        = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

			// Hidden address/company fields are auto-filled, so trim them instead of rejecting the quote
			$customer_cep          = mb_substr( $customer_cep, 0, 9 );
			$customer_city         = mb_substr( $customer_city, 0, 200 );
			$customer_state        = mb_substr( $customer_state, 0, 2 );
			$customer_neighborhood = mb_substr( $customer_neighborhood, 0, 200 );
			$customer_address      = mb_substr( $customer_address, 0, 200 );
			$customer_company      = mb_substr( $customer_company, 0, 200 );

			// Validate inputs (length limits match the maxlength of the form fields)
			if ( empty( $customer_name ) || strlen( $customer_name ) < 3 ) {
				wp_send_json_error( array( 'message' => __( 'Por favor, informe seu nome (mínimo 3 caracteres).', 'confiar-catalog-mode' ) ) );
			}

			if ( mb_strlen( $customer_name ) > 100 ) {
				wp_send_json_error( array( 'message' => __( 'O nome deve ter no máximo 100 caracteres.', 'confiar-catalog-mode' ) ) );
			}

			if ( mb_strlen( $message ) > 500 ) {
				wp_send_json_error( array( 'message' => __( 'A mensagem deve ter no máximo 500 caracteres.', 'confiar-catalog-mode' ) ) );
			}

			if ( ! is_email( $customer_email ) ) {
				wp_send_json_error( array( 'message' => __( 'Por favor, informe um e-mail válido.', 'confiar-catalog-mode' ) ) );
			}

			if ( strlen( preg_replace( '/\D/', '', $customer_phone ) ) < 8 || strlen( $customer_phone ) > 20 ) {
				wp_send_json_error( array( 'message' => __( 'Por favor, informe um telefone válido.', 'confiar-catalog-mode' ) ) );
			}

			// CNPJ server-side validation (if provided)
			if ( ! empty( $customer_cnpj ) && ! $this->is_valid_cnpj( $customer_cnpj ) ) {
				wp_send_json_error( array( 'message' => __( 'CNPJ inválido. Verifique os dígitos informados.', 'confiar-catalog-mode' ) ) );
			}

			if ( $product_id <= 0 || ! $this->is_quotable_product( wc_get_product( $product_id ) ) ) {
				wp_send_json_error( array( 'message' => __( 'Produto inválido.', 'confiar-catalog-mode' ) ) );
			}

			if ( $quantity <= 0 ) {
				wp_send_json_error( array( 'message' => __( 'Por favor, informe uma quantidade válida.', 'confiar-catalog-mode' ) ) );
			}

			// Only valid submissions count, so a typo never locks a customer out
			if ( ! $this->consume_rate_limit() ) {
				wp_send_json_error( array( 'message' => __( 'Muitas solicitações em pouco tempo. Aguarde alguns minutos e tente novamente.', 'confiar-catalog-mode' ) ) );
			}

			// Get or create customer
			$customer_id = $this->get_or_create_customer( $customer_name, $customer_email );

			if ( is_wp_error( $customer_id ) ) {
				wp_send_json_error( array( 'message' => $customer_id->get_error_message() ) );
			}

			// Create order
			$order = $this->create_quote_order( $customer_id, $product_id, $quantity, $message, $customer_email, $customer_phone, $customer_cnpj, $customer_cep, $customer_city, $customer_state, $customer_neighborhood, $customer_address, $customer_company );

			if ( is_wp_error( $order ) ) {
				wp_send_json_error( array( 'message' => $order->get_error_message() ) );
			}

			// Send email notifications
			do_action( 'confiar_quote_submitted', $order, $customer_name, $customer_email );

			wp_send_json_success(
				array(
					'message'  => __( 'Quote submitted successfully!', 'confiar-catalog-mode' ),
					'order_id' => $order->get_id(),
				)
			);
		}

		private function get_or_create_customer( $name, $email ) {
			// Logged-in customers always get the quote in their own account
			if ( is_user_logged_in() ) {
				return get_current_user_id();
			}

			// The e-mail belongs to an account, but the visitor has not proven to be its owner:
			// keep it as a guest order instead of writing to someone else's history
			if ( get_user_by( 'email', $email ) ) {
				return 0;
			}

			// Create new customer
			$username = $this->generate_username( $email );

			// Let WooCommerce generate the password, so its welcome e-mail includes the link to set a new one.
			// A password created here would never reach the customer, who could not log in to pay.
			$generate_password = function () {
				return 'yes';
			};
			add_filter( 'pre_option_woocommerce_registration_generate_password', $generate_password );
			$customer_id = wc_create_new_customer( $email, $username );
			remove_filter( 'pre_option_woocommerce_registration_generate_password', $generate_password );

			if ( is_wp_error( $customer_id ) ) {
				return $customer_id;
			}

			// Update user display name
			wp_update_user(
				array(
					'ID'           => $customer_id,
					'display_name' => $name,
					'first_name'   => $this->extract_first_name( $name ),
					'last_name'    => $this->extract_last_name( $name ),
				)
			);

			return $customer_id;
		}

		private function is_quotable_product( $product ) {
			if ( ! $product || 'publish' !== $product->get_status() ) {
				return false;
			}

			// A published variation may belong to a draft or private product
			if ( $product->is_type( 'variation' ) ) {
				return 'publish' === get_post_status( $product->get_parent_id() );
			}

			return true;
		}

		/**
		 * Counts one submission for the visitor's IP. Returns false when the limit was reached.
		 */
		private function consume_rate_limit() {
			$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';

			// Sites behind a proxy that does not restore the real visitor IP can provide it here
			$ip  = (string) apply_filters( 'confiar_quote_rate_limit_ip', $ip );
			$max = (int) apply_filters( 'confiar_quote_rate_limit_max', self::RATE_LIMIT_MAX );

			if ( '' === $ip || $max <= 0 ) {
				return true;
			}

			$key  = 'confiar_quote_limit_' . md5( $ip );
			$data = get_transient( $key );

			if ( ! is_array( $data ) || $data['expires'] <= time() ) {
				$data = array(
					'count'   => 0,
					'expires' => time() + self::RATE_LIMIT_WINDOW,
				);
			}

			if ( $data['count'] >= $max ) {
				return false;
			}

			$data['count']++;
			// Keep the original expiry so the window does not slide on every submission
			set_transient( $key, $data, max( 1, $data['expires'] - time() ) );

			return true;
		}

		private function generate_username( $email ) {
			$username = explode( '@', $email )[0];
			$original = $username;
			$counter  = 1;

			// Check if username exists and generate unique one
			while ( username_exists( $username ) ) {
				$username = $original . $counter;
				$counter++;
			}

			return $username;
		}

		private function extract_first_name( $full_name ) {
			$parts = explode( ' ', trim( $full_name ) );
			return isset( $parts[0] ) ? $parts[0] : $full_name;
		}

		private function is_valid_cnpj( $cnpj ) {
			$cnpj = preg_replace( '/\D/', '', $cnpj );
			if ( strlen( $cnpj ) !== 14 ) return false;
			if ( preg_match( '/^(\d)\1+$/', $cnpj ) ) return false;

			$calc = function( $cnpj, $len ) {
				$sum = 0;
				$pos = $len - 7;
				for ( $i = $len; $i >= 1; $i-- ) {
					$sum += (int) $cnpj[ $len - $i ] * $pos--;
					if ( $pos < 2 ) $pos = 9;
				}
				$r = $sum % 11 < 2 ? 0 : 11 - ( $sum % 11 );
				return $r;
			};

			return $calc( $cnpj, 12 ) === (int) $cnpj[12] &&
			       $calc( $cnpj, 13 ) === (int) $cnpj[13];
		}

		private function extract_last_name( $full_name ) {
			$parts = explode( ' ', trim( $full_name ) );
			return isset( $parts[1] ) ? implode( ' ', array_slice( $parts, 1 ) ) : '';
		}

		private function create_quote_order( $customer_id, $product_id, $quantity, $message, $customer_email, $customer_phone = '', $customer_cnpj = '', $customer_cep = '', $customer_city = '', $customer_state = '', $customer_neighborhood = '', $customer_address = '', $customer_company = '' ) {
			$product = wc_get_product( $product_id );

			if ( ! $product ) {
				return new WP_Error( 'invalid_product', __( 'Product not found.', 'confiar-catalog-mode' ) );
			}

			// Create order
			$order = wc_create_order(
				array(
					'customer_id' => $customer_id,
					'status'      => 'wc-rfq',
				)
			);

			if ( is_wp_error( $order ) ) {
				return $order;
			}

			// Add product to order
			$order->add_product( $product, $quantity );

			// Set billing data (native WooCommerce fields)
			$order->set_billing_email( $customer_email );
			if ( $customer_company ) {
				$order->set_billing_company( $customer_company );
			}
			if ( $customer_phone ) {
				$order->set_billing_phone( $customer_phone );
			}
			if ( $customer_cep ) {
				$order->set_billing_postcode( preg_replace( '/\D/', '', $customer_cep ) );
			}
			if ( $customer_city ) {
				$order->set_billing_city( $customer_city );
			}
			if ( $customer_state ) {
				$order->set_billing_state( $customer_state );
				$order->set_billing_country( 'BR' );
			}
			if ( $customer_address ) {
				$order->set_billing_address_1( $customer_address );
			}
			if ( $customer_neighborhood ) {
				$order->set_billing_address_2( $customer_neighborhood );
			}

			$order->add_order_note( __( 'Orçamento solicitado via formulário rápido.', 'confiar-catalog-mode' ), false );

			if ( ! empty( $message ) ) {
				$order->add_order_note(
					__( 'Mensagem do cliente: ', 'confiar-catalog-mode' ) . wp_kses_post( $message ),
					false
				);
			}

			// Save custom meta
			$order->update_meta_data( '_quote_client_email', $customer_email );
			$order->update_meta_data( '_quote_message', $message );
			$order->update_meta_data( '_quote_request_date', current_time( 'mysql' ) );
			if ( $customer_cnpj ) {
				$order->update_meta_data( '_quote_cnpj', $customer_cnpj );
			}
			if ( $customer_company ) {
				$order->update_meta_data( '_quote_company', $customer_company );
			}

			$order->calculate_totals();
			$order->save();

			return $order;
		}
	}
}
