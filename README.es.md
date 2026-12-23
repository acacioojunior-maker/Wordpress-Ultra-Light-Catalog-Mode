# Confiar Catalog Mode

[English](README.md) · [Português (Brasil)](README.pt-BR.md) · **Español**

Plugin ligero para WordPress que convierte una tienda WooCommerce en un **catálogo B2B con solicitudes de presupuesto**. Oculta los precios de los productos, reemplaza el botón de compra por un formulario de presupuesto y permite responder a cada solicitud desde la pantalla de pedidos de WooCommerce.

Fue creado para distribuidores, mayoristas e industrias de Brasil que venden por cotización, sin mostrar precios al público.

## Funciones

**Para el cliente**
- Formulario de presupuesto en una ventana modal, en las páginas de tienda, categoría, etiqueta y producto
- Campos para empresas: nombre, correo electrónico, teléfono, CNPJ (identificación fiscal de empresas en Brasil), CEP (código postal brasileño), cantidad y mensaje
- Máscaras de entrada para teléfono, CNPJ y CEP
- Validación de los dígitos del CNPJ, en el navegador y en el servidor
- Datos de la empresa completados a partir del CNPJ (Brasil API) y dirección a partir del CEP (ViaCEP)
- Correo de confirmación e historial de presupuestos en *Mi cuenta* para clientes con sesión iniciada

**Para la tienda**
- Una casilla activa o desactiva el modo catálogo
- Cada solicitud se convierte en un pedido de WooCommerce con su propio estado "Orçamento Pendente" (presupuesto pendiente)
- Cuenta de cliente creada automáticamente con la primera solicitud de un correo nuevo
- Panel de respuesta dentro del pedido: se indican precio y mensaje, y el cliente los recibe por correo
- Textos del botón y del aviso configurables
- Compatible con el almacenamiento de pedidos de alto rendimiento de WooCommerce (HPOS)
- Avisos de actualización en el escritorio de WordPress

**Protección contra abusos**
- Verificación de nonce, saneamiento y límite de longitud de los datos en el servidor
- Límite de 10 envíos válidos por dirección IP cada 10 minutos
- Las solicitudes se vinculan a una cuenta existente solo cuando su titular ha iniciado sesión
- No se pueden presupuestar productos en borrador ni privados

## Cómo funciona

1. El cliente hace clic en el botón de presupuesto y completa el formulario.
2. El plugin crea el pedido y envía un correo al cliente y otro a la tienda.
3. La tienda abre el pedido, indica precio y mensaje, y envía la respuesta.
4. El cliente recibe la propuesta por correo, con un enlace a la página de pago del pedido.

Cuando la respuesta incluye un precio, este pasa a ser el valor final de los productos del pedido, con impuestos, y el pedido cambia a *Pendiente de pago*. La tienda puede enviar un nuevo precio hasta que el cliente pague.

El cliente nuevo recibe un enlace para definir su contraseña en el correo de bienvenida de WooCommerce e inicia sesión para pagar.

## Requisitos

- WordPress 5.0 o superior
- WooCommerce 3.9 o superior
- PHP 7.2 o superior

La interfaz que ve el cliente está en portugués de Brasil.

## Instalación

1. Descargue el [ZIP del plugin](https://github.com/acacioojunior-maker/Wordpress-Ultra-Light-Catalog-Mode/archive/refs/heads/main.zip).
2. En WordPress, vaya a **Plugins → Añadir nuevo → Subir plugin**, instálelo y actívelo.
3. Vaya a **Ajustes → Catalog Mode** y marque **Enable Catalog Mode**.

## Para desarrolladores

```php
// Se ejecuta después de enviar un presupuesto. Útil para integraciones con CRM o automatizaciones.
add_action( 'confiar_quote_submitted', function ( $order, $customer_name, $customer_email ) {
	// ...
}, 10, 3 );

// Cambia el número de envíos permitidos por IP cada 10 minutos. Use 0 para desactivar el límite.
add_filter( 'confiar_quote_rate_limit_max', function () {
	return 20;
} );
```

Si el sitio usa un proxy o CDN y el servidor no restaura la IP real del visitante, indíquela con el filtro `confiar_quote_rate_limit_ip`. De lo contrario, distintos visitantes pueden compartir el mismo límite.

| Ruta | Función |
|---|---|
| `includes/class-product-display.php` | Oculta precios y reemplaza los botones |
| `includes/class-quote-form.php` | Formulario de presupuesto |
| `includes/class-order-handler.php` | Validación, límites y creación del pedido |
| `includes/class-admin-quote-manager.php` | Panel de respuesta en el pedido |
| `includes/class-email-notifier.php` | Correos de notificación |
| `includes/class-settings.php` | Página de ajustes |

Al borrar el plugin se eliminan sus ajustes y los presupuestos abiertos pasan a *Pendiente de pago*. Desactivarlo no cambia nada.

## Historial de versiones

Consulte [CHANGELOG.md](CHANGELOG.md) (en portugués).

## Licencia

[GPL-2.0-or-later](LICENSE)

## Créditos

Las actualizaciones usan [Plugin Update Checker](https://github.com/YahnisElsts/plugin-update-checker). Las consultas usan [Brasil API](https://brasilapi.com.br) y [ViaCEP](https://viacep.com.br).
