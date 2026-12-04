# Rianú ríomhthráchtála

Tomhais imeachtaí an tsiopa agus ceannacháin le Google Analytics 4 bunaithe ar thoiliú anailíse.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_ga4_v2` · `1.01.02`

Treoir úsáideora roinnte ag leaganacha réigiúnacha; gan athbhreithniú ó chainteoir dúchais. Tá sonraí breise d’fhorbróirí sa tagairt theicniúil Bhéarla.

<!-- user-guide:overview -->
## Forbhreathnú

Tomhas cuairteanna agus ríomhthráchtála GA4 de réir toilithe.

<!-- user-guide:features -->
## Príomhghnéithe

page_view, view_item tosaigh, view_cart, begin_checkout, difríochtaí cainníochta agus purchase údaraithe go huathoibríoch. Teastaíonn oiriúnóirí do liostaí, roghnú, seachadadh/íocaíocht; níl refund curtha i bhfeidhm.

<!-- user-guide:requirements -->
## Riachtanais

Teastaíonn riarthóir, siopa oibre, JavaScript agus crúcaí téama. Cumraigh gach siopa ar leithligh.

<!-- user-guide:platforms -->
## Leaganacha tacaithe

Sprioc: PrestaShop 8.x/9.x. Comhréir atá comhoiriúnach le PHP 7.4; úsáid an PHP a éilíonn do PrestaShop agus tástáil an tsuiteáil.

<!-- user-guide:installation -->
## Suiteáil

Déan cúltaca agus tástáil i dtimpeallacht tástála. Íoslódáil ZIP suiteála agus SHA256 ó cheangaltáin eisiúna GitHub, fíoraigh an hais agus uaslódáil sa bhainisteoir modúl. Ná suiteáil an Source code ZIP uathoibríoch.

<!-- user-guide:configuration -->
## Cumraíocht

Cuir GA4 Measurement ID G-…, an fhoinse cheart agus Debug roghnach isteach. Orduithe: aitheantas idirbhirt/íos-ID. Ardleibhéal: catagóirí, User-ID/ceannacháin fheabhsaithe roghnacha; cumraigh Google/GTM ar leithligh.

<!-- user-guide:consent -->
## Comhtháthú toilithe

Uathoibríoch: JOObox dúchasach nó Cookiebot soiléir. Bacann Basic anailís anaithnid/diúltaithe; is eisceacht theoranta Google é Advanced follasach. Tá toilithe fógraíochta neamhspleách; bacann tarraingt siar imeachtaí neamhúdaraithe amach anseo.

<!-- user-guide:usage -->
## Úsáid

Úsáid GA4 DebugView agus diagnóisic. Seolann ciseán1→2 quantity 1; gan imeachtaí dúblacha ó fhógraí dúbailte. Luachanna gan cháin; purchase tar éis lascainí gan seachadadh/pacáistiú. Fanann scroll/user_engagement uathoibríoch ag Google. Tá deisiú an chiseáin ag fanacht le glacadh sa DebugView.

<!-- user-guide:verification -->
## Tástáil agus fíorú

Tástáil toiliú anaithnid, diúltaithe, tugtha, athchóirithe agus tarraingthe siar; líonra, stóráil, suimeanna agus deighilt siopaí. Ní chruthaíonn diagnóisic glacadh an tsoláthraí.

<!-- user-guide:troubleshooting -->
## Fabhtcheartú

Seiceáil siopa, foinse toilithe, socruithe, crúcaí, CSP, bacóirí fógraí agus taisce. Ná cuir toiliú i bhfeidhm ná roinn eochracha/sonraí custaiméirí.

<!-- user-guide:limitations -->
## Comhoiriúnacht agus teorainneacha

Gan deimhniú ginearálta dlíthiúil nó ardáin. Tástáil téama, seiceáil amach, barrfheabhsú, brabhsálaithe agus ilsiopa. Ní féidir sonraí seolta a aisghairm; braitheann glanadh SDK ar an soláthraí.

<!-- user-guide:faq -->
## Ceisteanna coitianta

Gan tomhas? Seiceáil an fíorthoiliú anailíse ar dtús. Ní chumraíonn an modúl cuntais Google/Heureka ná ní bhacann sé scripteanna eile go huathoibríoch.

<!-- user-guide:updates -->
## Nuashonruithe

Déan cúltaca, tástáil ZIP ceadaithe agus déan tástálacha glactha arís. Ní shuiteálann seiceáil leaganacha nuashonruithe go huathoibríoch.

<!-- user-guide:license -->
## Ceadúnas

Ceadúnas saincheaptha bunaithe ar MIT, ní MIT caighdeánach. Coinnigh nasc joobox.eu infheicthe inchliceáilte i mbuntásc gach siopa; roinneann modúil nasc amháin.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Údar agus tacaíocht

Níl tacaíocht theicniúil aonair sa mhodúl GitHub saor in aisce seo. Is seirbhísí íoctha Joobox PrestaShop Cloud iad suiteáil, cumraíocht, tástáil táirgthe, nuashonruithe agus fabhtcheartú, nó aontaítear iad le JOO INTERNET MEDIA LTD.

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
