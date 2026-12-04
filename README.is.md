# Rakning netverslunar

Mældu atburði og kaup í verslun með Google Analytics 4 byggt á samþykki greiningar.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_ga4_v2` · `1.01.02`

Notendaleiðbeiningar sameiginlegar svæðisbundnum afbrigðum; ekki yfirfarnar af móðurmálshafa. Nánari upplýsingar fyrir forritara eru í enskri tæknilýsingu.

<!-- user-guide:overview -->
## Yfirlit

GA4-mæling heimsókna og netverslunar samkvæmt samþykki.

<!-- user-guide:features -->
## Helstu eiginleikar

Sjálfvirk page_view, upphafleg view_item, view_cart, begin_checkout, magnmunur og heimiluð purchase. Listar, val, sending/greiðsla þurfa aðlögun; refund vantar.

<!-- user-guide:requirements -->
## Kröfur

Stjórnandaaðgangur, virk verslun, JavaScript og krókar þemans nauðsynleg. Stillið hverja verslun sérstaklega.

<!-- user-guide:platforms -->
## Studdar útgáfur

Markmið: PrestaShop 8.x/9.x. Málskipan samhæfð PHP 7.4; notið PHP sem viðkomandi PrestaShop-útgáfa krefst og prófið uppsetningu.

<!-- user-guide:installation -->
## Uppsetning

Takið afrit og prófið í prófunarumhverfi. Sækið uppsetningar-ZIP og SHA256 úr GitHub-útgáfuviðhengjum, staðfestið gátsummu og hlaðið upp í einingastjóra. Ekki setja upp sjálfvirkt Source code ZIP.

<!-- user-guide:configuration -->
## Stillingar

Sláið inn GA4 Measurement ID G-…, réttan gjafa og valfrjálst Debug. Pantanir: færsluauðkenni/lágmarks-ID. Ítarlegt: flokkar, valfrjálst User-ID/auðguð kaup; stillið Google/GTM sérstaklega.

<!-- user-guide:consent -->
## Samþætting samþykkis

Sjálfvirkt: innbyggt JOObox eða ótvírætt Cookiebot. Basic lokar óþekktri/hafnaðri greiningu; sérstaklega valið Advanced er takmörkuð Google-undantekning. Auglýsingasamþykki óháð; afturköllun lokar framtíðaratburðum án heimildar.

<!-- user-guide:usage -->
## Notkun

Notið GA4 DebugView og greiningu. Karfa1→2 sendir quantity 1; tvöfaldar tilkynningar án tvöfaldra atburða. Fjárhæðir án skatta; purchase eftir afslátt án sendingar/pökkunar. scroll/user_engagement áfram sjálfvirk hjá Google. Körfuleiðrétting bíður samþykkis söluaðila í DebugView.

<!-- user-guide:verification -->
## Prófanir og staðfesting

Prófið óþekkt, hafnað, veitt, endurheimt og afturkallað samþykki; net, geymslu, fjárhæðir og aðskilnað verslana. Greining sannar ekki móttöku þjónustuveitanda.

<!-- user-guide:troubleshooting -->
## Úrræðaleit

Athugið verslun, samþykkisgjafa, stillingar, króka, CSP, auglýsingablokkara og skyndiminni. Ekki þvinga samþykki eða deila lyklum/viðskiptavinagögnum.

<!-- user-guide:limitations -->
## Samhæfni og takmarkanir

Engin almenn laga- eða vettvangsvottun. Prófið þema, greiðsluferli, hagræðingu, vafra og margar verslanir. Send gögn verða ekki afturkölluð; hreinsun SDK fer eftir þjónustuveitanda.

<!-- user-guide:faq -->
## Algengar spurningar

Engin mæling? Athugið fyrst raunverulegt greiningarsamþykki. Einingin stillir ekki Google/Heureka-reikninga og lokar ekki sjálfkrafa fyrir önnur skriftuforrit.

<!-- user-guide:updates -->
## Uppfærslur

Takið afrit, prófið samþykkt ZIP og endurtakið samþykkisprófanir. Útgáfuathugun setur ekki upp uppfærslur sjálfkrafa.

<!-- user-guide:license -->
## Leyfi

Sérsniðið leyfi byggt á MIT, ekki staðlað MIT. Haldið sýnilegum smellanlegum joobox.eu-tengli í fæti hverrar verslunar; einingar deila einum tengli.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Höfundur og aðstoð

Þessi ókeypis GitHub-eining býður ekki einstaklingsbundna tækniaðstoð. Uppsetning, stillingar, framleiðsluprófanir, uppfærslur og úrræðaleit eru gjaldskyld Joobox PrestaShop Cloud-þjónusta eða sérstaklega samið við JOO INTERNET MEDIA LTD.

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
