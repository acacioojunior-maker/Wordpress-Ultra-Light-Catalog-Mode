# Confiar Catalog Mode

[English](README.md) · **Português (Brasil)** · [Español](README.es.md)

Plugin leve para WordPress que transforma uma loja WooCommerce em um **catálogo B2B com pedidos de orçamento**. Ele oculta os preços dos produtos, troca o botão de compra por um formulário de orçamento e permite responder a cada solicitação pela tela de pedidos do WooCommerce.

Foi criado para distribuidoras, atacadistas e indústrias que vendem por cotação, sem exibir preços ao público.

## Recursos

**Para o cliente**
- Formulário de orçamento em janela modal, nas páginas de loja, categoria, tag e produto
- Campos para empresas: nome, e-mail, telefone, CNPJ, CEP, quantidade e mensagem
- Máscaras de digitação para telefone, CNPJ e CEP
- Validação dos dígitos do CNPJ, no navegador e no servidor
- Dados da empresa preenchidos pelo CNPJ (Brasil API) e endereço pelo CEP (ViaCEP)
- E-mail de confirmação e histórico de orçamentos em *Minha conta* para clientes logados

**Para a loja**
- Uma caixa de seleção ativa ou desativa o modo catálogo
- Cada solicitação vira um pedido do WooCommerce com o status próprio "Orçamento Pendente"
- Conta de cliente criada automaticamente na primeira solicitação de um e-mail novo
- Painel de resposta dentro do pedido: informe preço e mensagem, e o cliente recebe por e-mail
- Textos do botão e do aviso configuráveis
- Compatível com o armazenamento de pedidos de alto desempenho do WooCommerce (HPOS)
- Aviso de atualização no painel do WordPress

**Proteção contra abuso**
- Verificação de nonce, sanitização e limite de tamanho dos dados no servidor
- Limite de 10 envios válidos por endereço IP a cada 10 minutos
- Solicitações vinculadas a uma conta existente só quando o dono está logado
- Produtos em rascunho ou privados não podem ser orçados

## Como funciona

1. O cliente clica no botão de orçamento e preenche o formulário.
2. O plugin cria o pedido e envia um e-mail ao cliente e outro à loja.
3. A loja abre o pedido, informa preço e mensagem e envia a resposta.
4. O cliente recebe a proposta por e-mail, com um link para a página de pagamento do pedido.

Quando a resposta inclui um preço, ele passa a ser o valor final dos produtos do pedido, com impostos, e o pedido muda para *Pagamento pendente*. A loja pode enviar um novo preço até o cliente pagar.

O cliente novo recebe um link para definir a senha no e-mail de boas-vindas do WooCommerce e entra na conta para pagar.

## Requisitos

- WordPress 5.0 ou superior
- WooCommerce 3.9 ou superior
- PHP 7.2 ou superior

A interface exibida ao cliente está em português do Brasil.

## Instalação

1. Baixe o [ZIP do plugin](https://github.com/acacioojunior-maker/Wordpress-Ultra-Light-Catalog-Mode/archive/refs/heads/main.zip).
2. No WordPress, acesse **Plugins → Adicionar novo → Enviar plugin**, instale e ative.
3. Acesse **Configurações → Catalog Mode** e marque **Enable Catalog Mode**.

## Para desenvolvedores

```php
// Executa depois que um orçamento é enviado. Útil para integrar com CRM ou automações.
add_action( 'confiar_quote_submitted', function ( $order, $customer_name, $customer_email ) {
	// ...
}, 10, 3 );

// Altera o número de envios permitidos por IP a cada 10 minutos. Use 0 para desativar o limite.
add_filter( 'confiar_quote_rate_limit_max', function () {
	return 20;
} );
```

Se o site usa proxy ou CDN e o servidor não restaura o IP real do visitante, informe-o pelo filtro `confiar_quote_rate_limit_ip`. Caso contrário, visitantes diferentes podem dividir o mesmo limite.

| Caminho | Função |
|---|---|
| `includes/class-product-display.php` | Oculta preços e troca os botões |
| `includes/class-quote-form.php` | Formulário de orçamento |
| `includes/class-order-handler.php` | Validação, limites e criação do pedido |
| `includes/class-admin-quote-manager.php` | Painel de resposta no pedido |
| `includes/class-email-notifier.php` | E-mails de notificação |
| `includes/class-settings.php` | Página de configurações |

Excluir o plugin remove as configurações e muda os orçamentos abertos para *Pagamento pendente*. Desativar não altera nada.

## Histórico de versões

Veja o [CHANGELOG.md](CHANGELOG.md).

## Licença

[GPL-2.0-or-later](LICENSE)

## Créditos

As atualizações usam o [Plugin Update Checker](https://github.com/YahnisElsts/plugin-update-checker). As consultas usam a [Brasil API](https://brasilapi.com.br) e o [ViaCEP](https://viacep.com.br).
