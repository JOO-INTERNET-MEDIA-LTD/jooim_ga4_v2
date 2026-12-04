# Acompanhamento do comércio eletrónico

Avalie eventos e compras da loja com o Google Analytics 4 com base no consentimento analítico.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_ga4_v2` · `1.01.02`

Guia partilhado pelas variantes regionais; sem revisão por falante nativo. A referência técnica inglesa contém mais detalhes para programadores.

<!-- user-guide:overview -->
## Visão geral

Medição GA4 de visitas e comércio eletrónico conforme consentimento.

<!-- user-guide:features -->
## Funcionalidades

page_view, view_item inicial, view_cart, begin_checkout, diferenças de quantidade e purchase autorizado automáticos. Listas, seleção, envio/pagamento precisam de adaptadores; refund ausente.

<!-- user-guide:requirements -->
## Requisitos

Requer administrador, loja funcional, JavaScript e hooks do tema. Configure cada loja separadamente.

<!-- user-guide:platforms -->
## Versões suportadas

Objetivo: PrestaShop 8.x/9.x. Sintaxe compatível com PHP 7.4; utilize o PHP exigido pela sua versão PrestaShop e teste a instalação.

<!-- user-guide:installation -->
## Instalação

Faça cópia e teste em pré-produção. Descarregue ZIP de instalação e SHA256 dos anexos GitHub, verifique a soma e carregue pelo gestor de módulos. Não instale Source code ZIP automático.

<!-- user-guide:configuration -->
## Configuração

Introduza GA4 Measurement ID G-…, origem correspondente e Debug opcional. Encomendas: identidade transação/ID mínimo. Avançado: categorias, User-ID e compras melhoradas opcionais; configure Google/GTM separadamente.

<!-- user-guide:consent -->
## Integração do consentimento

Automático: JOObox nativo ou Cookiebot inequívoco. Basic bloqueia análise desconhecida/recusada; Advanced explícito é exceção Google restrita. Autorizações publicitárias independentes; retirada bloqueia futuros eventos não autorizados.

<!-- user-guide:usage -->
## Utilização

Use GA4 DebugView e diagnóstico. Carrinho1→2 envia quantity 1; notificações duplas sem duplicados. Valores sem impostos; purchase após descontos sem envio/embalagem. scroll/user_engagement continuam automáticos Google. Correção do carrinho aguarda aceitação no DebugView.

<!-- user-guide:verification -->
## Testes e verificação

Teste consentimento desconhecido, recusado, concedido, restaurado e retirado; rede, armazenamento, valores e isolamento das lojas. O diagnóstico não prova receção pelo fornecedor.

<!-- user-guide:troubleshooting -->
## Resolução de problemas

Verifique loja, origem do consentimento, definições, hooks, CSP, bloqueadores e cache. Não force consentimento nem divulgue chaves/dados de clientes.

<!-- user-guide:limitations -->
## Compatibilidade e limites

Sem certificação jurídica ou universal da plataforma. Teste tema, checkout, otimização, navegadores e multiloja. Dados enviados não podem ser recuperados; limpeza do SDK depende do fornecedor.

<!-- user-guide:faq -->
## Perguntas frequentes

Sem medição? Verifique primeiro o consentimento analítico real. O módulo não configura contas Google/Heureka nem bloqueia automaticamente scripts alheios.

<!-- user-guide:updates -->
## Atualizações

Faça cópia, teste o ZIP aprovado e repita a aceitação. A verificação de versões não instala atualizações automaticamente.

<!-- user-guide:license -->
## Licença

Licença própria derivada de MIT, não MIT padrão. Mantenha a ligação joobox.eu visível e clicável no rodapé de cada loja; os módulos partilham uma ligação.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Autor e apoio

Este módulo GitHub gratuito não inclui apoio técnico individual. Instalação, configuração, testes produtivos, atualizações e resolução de problemas são serviços pagos Joobox PrestaShop Cloud ou acordados com JOO INTERNET MEDIA LTD.

[JOO INTERNET MEDIA LTD](https://joobox.eu/) · [Joobox](https://support.joobox.eu) · [GitHub](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_ga4_v2)

<!-- user-guide:example -->
```text
PrestaShop 8.x / 9.x
jooim_ga4_v2 1.01.02
```

```js
window.jooboxGa4.diagnostics();
```

`page_view` · `view_item` · `view_cart` · `begin_checkout` · `add_to_cart` · `remove_from_cart` · `purchase`

[English](README.md#technical-reference)
