# churros

Site de venda de churros desenvolvido em dupla, com páginas de compra, gerenciamento de pedidos e integração de pagamento com o Mercado Pago.

## Funcionalidades (pelo código)

- Página inicial e páginas de compra (`compra.php`, `comprar.php`, `Comprar2.php`)
- Gerenciamento de pedidos (`gerenciadorPedidos.php`)
- Conexão com banco de dados (`conexao.php`)
- Integração com Mercado Pago (SDK em `vendor/mercadopago/`)

## Tecnologias

- PHP
- CSS e JavaScript
- Composer (`composer.json`)
- Mercado Pago SDK

## Como rodar

1. Instale um servidor local com PHP e MySQL (por exemplo, XAMPP ou WAMP) e o Composer.
2. Rode `composer install` para instalar as dependências.
3. Ajuste as credenciais do banco em `conexao.php` e as credenciais do Mercado Pago no código.
4. Coloque os arquivos na pasta do servidor web e acesse `index.php` pelo navegador.

## O que aprendi

- Fluxo de compra e gerenciamento de pedidos em PHP
- Integração com meio de pagamento (Mercado Pago)
- Trabalho em dupla com Git/GitHub

## Visual / prévia

Páginas com CSS próprio e layout em cards de produtos (compra e gerenciamento de pedidos). Para ver o site, rode localmente com PHP/MySQL e acesse `index.php`.

