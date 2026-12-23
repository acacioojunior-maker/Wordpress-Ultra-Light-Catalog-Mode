# Changelog

## Não lançado
* O preço cotado passa a ser o valor do pedido, que muda para "Pagamento pendente" e pode ser pago pelo link do e-mail
* A loja pode enviar um novo preço até o cliente pagar
* Clientes novos recebem o link para definir a senha
* E-mail da proposta totalmente em português
* Adiciona a licença GPL-2.0-or-later
* Vincula o orçamento a uma conta existente só quando o cliente está logado
* Limita a 10 envios válidos por IP a cada 10 minutos
* Recusa produtos em rascunho ou privados
* Aplica no servidor os limites de tamanho do formulário
* Avisa no formulário que o login permite acompanhar o orçamento

## 1.1.4
* Traduz botão "Quick Quote" para "Pedir orçamento". Migração automática do banco. Feedback imediato de CNPJ inválido ao sair do campo (erro em vermelho sem precisar submeter o formulário).

## 1.1.3
* Salva razão social no campo nativo set_billing_company() do WooCommerce — aparece direto na seção de faturamento do pedido.

## 1.1.2
* Autocomplete de CNPJ via Brasil API: preenche razão social, endereço, cidade, estado ao sair do campo. Exibe situação cadastral (ATIVA/BAIXADA). Salva razão social no pedido e exibe no painel admin.

## 1.1.1
* Remove botão laranja residual do add-to-cart no carrossel de produtos. Substitui texto "Item sob consulta." por link "Obter orçamento" nos cards de produto.

## 1.1.0
* Auto-update via raw.githubusercontent.com (sem GitHub API, sem rate limit).

## 1.0.9
* Botão de orçamento na página de produto com mesmo estilo verde do botão WhatsApp do tema Blonwe.

## 1.0.8
* Suporte a token GitHub via wp-config.php para evitar rate limiting da API.

## 1.0.7
* Corrige máscara de telefone que cortava o último dígito.

## 1.0.6
* Validação completa de CNPJ (algoritmo dígito verificador) e autocomplete de CEP via ViaCEP.

## 1.0.5
* Corrige bug crítico: hook de desativação convertia pedidos rfq→pending durante updates, destruindo orçamentos ativos
* Limpeza de dados (rfq→pending + remoção de opções) movida para `uninstall.php` — executa apenas ao deletar o plugin permanentemente

## 1.0.4
* Adiciona campos B2B ao formulário: **Telefone** (obrigatório, nativo WooCommerce), **CNPJ** (meta customizado) e **CEP** (nativo WooCommerce)
* Máscaras automáticas de digitação para Telefone `(00) 00000-0000`, CNPJ `00.000.000/0000-00` e CEP `00000-000`
* CNPJ e CEP em layout lado a lado, responsivo
* Metabox do admin agora exibe Telefone, CNPJ e CEP do cliente
* E-mail para admin inclui telefone clicável (`tel:`), CNPJ e CEP
* Link do e-mail admin atualizado para URL HPOS (`admin.php?page=wc-orders`)
* Todos os templates de e-mail traduzidos para português
* Implementa auto-update via GitHub usando plugin-update-checker v5.6
* Plugin URI atualizado para o repositório GitHub

## 1.0.3
* Traduz todos os textos de UI e e-mails para português (pt-BR)
* Adiciona cabeçalhos `From:` e `Reply-To:` corretos nos e-mails para melhor entregabilidade
* E-mail do admin: Reply-To aponta para o cliente (resposta direta via e-mail)
* E-mail do cliente: Reply-To aponta para a loja
* Placeholder padrão "Sua cotação de hoje." no campo de mensagem do vendedor
* Notas do pedido e labels de status em português

## 1.0.2
* Corrige compatibilidade com HPOS (High-Performance Order Storage)
* Adiciona declaração `FeaturesUtil::declare_compatibility()` antes da inicialização do WooCommerce
* Substitui `get_posts()` por `wc_get_orders()` na desativação (compatível com HPOS e CPT legado)
* Suporte a colunas nas telas de pedidos HPOS e legado simultaneamente

## 1.0.1
* Corrige status `wc-rfq` desaparecendo após primeiro request (mover `register_post_status` para hook `init`)
* Corrige metabox sempre mostrando "não é uma solicitação de orçamento" (`get_status()` retorna `rfq`, não `wc-rfq`)
* Corrige botão de orçamento não aparecendo em produto individual (produtos sem preço não disparam `woocommerce_after_add_to_cart_button`)
* Corrige botão WhatsApp do tema Blonwe não sendo removido corretamente

## 1.0.0
* Versão inicial
* Modo catálogo com toggle ON/OFF
* Modal de orçamento rápido
* Criação automática de cliente WooCommerce
* Status customizado "Orçamento Pendente" (wc-rfq)
* Metabox para resposta de orçamento no painel admin
* Notificações por e-mail para cliente e administrador
* Compatibilidade com dark mode via CSS variables
