# Confiar Catalog Mode

**English** · [Português (Brasil)](README.pt-BR.md) · [Español](README.es.md)

A lightweight WordPress plugin that turns a WooCommerce store into a **B2B catalog with quote requests**. It hides product prices, replaces the buy button with a quote form, and lets the store answer each request from the WooCommerce order screen.

It was built for distributors, wholesalers and manufacturers in Brazil that sell by quotation instead of showing public prices.

## Features

**For customers**
- Quote form in a modal, on shop, category, tag and product pages
- Business fields: name, e-mail, phone, CNPJ (Brazilian company ID), CEP (Brazilian postal code), quantity and message
- Input masks for phone, CNPJ and CEP
- CNPJ check-digit validation, in the browser and on the server
- Company details filled in from the CNPJ (Brasil API) and address from the CEP (ViaCEP)
- Confirmation e-mail, and quote history in *My account* for logged-in customers

**For the store**
- One checkbox turns catalog mode on or off
- Each request becomes a WooCommerce order with its own "Orçamento Pendente" (pending quote) status
- Customer account created automatically on the first request from a new e-mail
- Reply panel inside the order: enter a price and a message, and the customer gets them by e-mail
- Configurable button and notice text
- Compatible with WooCommerce High-Performance Order Storage (HPOS)
- Update notices in the WordPress dashboard

**Protection against abuse**
- Nonce verification, input sanitization and length limits on the server
- Limit of 10 valid submissions per IP address every 10 minutes
- Requests are linked to an existing account only when its owner is logged in
- Draft and private products cannot be quoted

## How it works

1. The customer clicks the quote button and fills in the form.
2. The plugin creates the order and e-mails both the customer and the store.
3. The store opens the order, enters the price and message, and sends the reply.
4. The customer receives the quote by e-mail, with a link to the order's payment page.

When the reply includes a price, it becomes the final value of the products in the order, taxes included, and the order changes to *Pending payment*. The store can send a new price until the customer pays.

A new customer receives a link to set a password in WooCommerce's welcome e-mail, and logs in to pay.

## Requirements

- WordPress 5.0 or later
- WooCommerce 3.9 or later
- PHP 7.2 or later

The customer-facing interface is in Brazilian Portuguese.

## Installation

1. Download the [plugin ZIP](https://github.com/acacioojunior-maker/Wordpress-Ultra-Light-Catalog-Mode/archive/refs/heads/main.zip).
2. In WordPress, go to **Plugins → Add New → Upload Plugin**, then install and activate it.
3. Go to **Settings → Catalog Mode** and select **Enable Catalog Mode**.

## For developers

```php
// Runs after a quote is submitted. Useful for CRM or automation integrations.
add_action( 'confiar_quote_submitted', function ( $order, $customer_name, $customer_email ) {
	// ...
}, 10, 3 );

// Changes the number of submissions allowed per IP every 10 minutes. Use 0 to disable the limit.
add_filter( 'confiar_quote_rate_limit_max', function () {
	return 20;
} );
```

If the site is behind a proxy or CDN and the server does not restore the visitor's real IP address, provide it with the `confiar_quote_rate_limit_ip` filter. Otherwise, different visitors may share the same limit.

| Path | Purpose |
|---|---|
| `includes/class-product-display.php` | Hides prices and replaces buttons |
| `includes/class-quote-form.php` | Quote form |
| `includes/class-order-handler.php` | Validation, limits and order creation |
| `includes/class-admin-quote-manager.php` | Reply panel in the order |
| `includes/class-email-notifier.php` | Notification e-mails |
| `includes/class-settings.php` | Settings page |

Deleting the plugin removes its settings and changes open quotes to *Pending payment*. Deactivating it changes nothing.

## Changelog

See [CHANGELOG.md](CHANGELOG.md) (in Portuguese).

## License

[GPL-2.0-or-later](LICENSE)

## Credits

Updates use [Plugin Update Checker](https://github.com/YahnisElsts/plugin-update-checker). Lookups use [Brasil API](https://brasilapi.com.br) and [ViaCEP](https://viacep.com.br).
