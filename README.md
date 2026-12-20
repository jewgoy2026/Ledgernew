# Trezornew

Versão estática em PHP do site institucional da Trezor. O inglês é o idioma padrão. O conteúdo de referência vem da [produção em 3 de dezembro de 2026](https://trezor.io).

## Executar

Na raiz do repositório, inicie o servidor com PHP 8.1 ou superior.

```sh
php -S 127.0.0.1:8077 -t public router.php
```

Abra [a página inicial](http://127.0.0.1:8077/). O projeto usa PHP, CSS e JavaScript nativo. As páginas, as imagens, os vídeos e os quatro pesos da fonte TT Satoshi são servidos localmente.

Em Apache, use `public/` como raiz do site. O arquivo `.htaccess` encaminha as URLs institucionais para `index.php`. O servidor web entrega diretamente as mídias e deve aceitar requisições HTTP Range para permitir o avanço dos vídeos.

## Idiomas e páginas

A raiz `/` abre em inglês, inclusive quando o navegador está em outro idioma. O seletor de idioma mantém a página atual. Os outros idiomas usam os prefixos `/cs`, `/de`, `/es`, `/fr`, `/id`, `/ja`, `/pt-br` e `/zh-cn`. Por exemplo, a página sobre a empresa fica em `/company` em inglês e `/pt-br/company` em português do Brasil.

| Conteúdo | Rota |
| --- | --- |
| Página inicial | `/` |
| Guia de conexão por modelo | `/connection-guide` |
| Sobre a Trezor | `/company` |
| Imprensa e mídia | `/press-and-media` |
| O que é uma carteira física | `/what-is-a-hardware-wallet` |
| Privacidade e segurança | `/why-trezor-is-secure` |
| Portal de segurança | `/security` |
| Acessibilidade | `/accessibility` |
| Termos de uso | `/terms-of-use` |
| Perguntas frequentes | `/faqs` |
| Programa de afiliados | `/affiliate` |

## Atualizar o conteúdo

As rotas são montadas em `app/routes.php`. A lista de idiomas fica em `app/locales.php`. Os catálogos em `app/locales/` reúnem traduções e metadados por idioma. Os arquivos em `views/pages/` contêm o conteúdo de cada página. O layout PHP inclui o cabeçalho e o rodapé compartilhados. Os arquivos em `public/assets/` implementam os menus, a busca de páginas, os acordeões, os carrosséis e os controles de vídeo.

O botão “Access online” abre o guia de conexão no idioma atual. A ilustração inicial pode ser pausada. “Concluir guia” retorna à página inicial no mesmo idioma. A verificação do aparelho ocorre no aplicativo Trezor Suite.

A busca percorre o índice institucional local. Os botões de compra, carrinho, aplicativo, moedas, suporte e assinatura da newsletter abrem os serviços oficiais. Promoções, notas de avaliações, notícias de segurança e depoimentos refletem a data de referência e precisam de revisão editorial em cada atualização.

A [issue de migração](https://github.com/jewgoy2026/Trezornew/issues/1) registra os critérios de aceite.
