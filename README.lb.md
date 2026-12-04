# Miessung vum Onlinehandel

Mooss Buttek Eventer a Akeef mat Google Analytics 4 baséiert op analytesch Zoustëmmung.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_ga4_v2` · `1.01.02`

Benotzerhandbuch fir regional Varianten; net vun engem Mammesproochler nogekuckt. Weider Entwécklerdetailer stinn an der englescher technescher Referenz.

<!-- user-guide:overview -->
## Iwwersiicht

GA4-Miessung vu Visiten an E-Commerce no Zoustëmmung.

<!-- user-guide:features -->
## Haaptfunktiounen

Automatesch page_view, éischten view_item, view_cart, begin_checkout, Quantitéitsënnerscheeder an autoriséierte purchase. Lëschten, Auswiel, Versand/Bezuele brauchen Adapter; refund feelt.

<!-- user-guide:requirements -->
## Viraussetzungen

Administrateur, funktionéierende Buttek, JavaScript an Theme-Hooks sinn néideg. All Buttek separat astellen.

<!-- user-guide:platforms -->
## Ënnerstëtzt Versiounen

Zil: PrestaShop 8.x/9.x. PHP 7.4-kompatibel Syntax; benotzt de PHP vun Ärer PrestaShop-Versioun an test d’Installatioun.

<!-- user-guide:installation -->
## Installatioun

Sécherheetskopie maachen an am Testbuttek testen. Installatiouns-ZIP a SHA256 aus de GitHub-Release-Annexen eroflueden, Hash kontrolléieren an am Modulmanager eroplueden. Net den automatesche Source code ZIP installéieren.

<!-- user-guide:configuration -->
## Astellungen

GA4 Measurement ID G-…, passend Quell an optional Debug aginn. Bestellungen: Transaktiounsidentitéit/Minimum-ID. Erweidert: Kategorien, optional User-ID/verbessert Akeef; Google/GTM separat astellen.

<!-- user-guide:consent -->
## Integratioun vun der Zoustëmmung

Automatesch: nativen JOObox oder eendeitege Cookiebot. Basic blockéiert onbekannt/refuséiert Analyse; ausdrécklechen Advanced ass limitéiert Google-Ausnam. Reklammszoustëmmunge sinn onofhängeg; Zeréckzéie blockéiert zukünfteg onerlaabt Evenementer.

<!-- user-guide:usage -->
## Benotzung

GA4 DebugView an Diagnostik benotzen. Wuerekuerf1→2 schéckt quantity 1; duebel Meldunge sollen net duebel moossen. Wäerter ouni Steier; purchase no Remisen ouni Versand/Verpakung. scroll/user_engagement bleiwe Google-automatesch. Kuerfreparatur waart op Händlerofnam am DebugView.

<!-- user-guide:verification -->
## Tester a Kontroll

Onbekannt, refuséiert, erdeelt, restauréiert an zeréckgezunn Zoustëmmung testen; Netzwierk, Späicher, Montanten a Buttekstrennung kontrolléieren. Diagnostik beweist keng Empfangsbestätegung vum Ubidder.

<!-- user-guide:troubleshooting -->
## Problemer léisen

Buttek, Zoustëmmungsquell, Astellungen, Hooks, CSP, Reklammblocker a Cache kontrolléieren. Keng Zoustëmmung erzwingen a keng Schlësselen/Clientendate verëffentlechen.

<!-- user-guide:limitations -->
## Kompatibilitéit a Grenzen

Keng allgemeng juristesch oder Plattformzertifizéierung. Theme, Checkout, Optimiséierung, Browser a Multibuttek testen. Geschéckt Date kënnen net zeréckgeholl ginn; SDK-Botze hänkt vum Ubidder of.

<!-- user-guide:faq -->
## Heefeg Froen

Keng Miessung? Fir d’éischt déi tatsächlech Analysezoustëmmung kontrolléieren. De Modul konfiguréiert keng Google/Heureka-Konten a blockéiert keng friem Skripten automatesch.

<!-- user-guide:updates -->
## Aktualiséierungen

Sécherheetskopie maachen, approuvéierten ZIP testen an Ofnam widderhuelen. Versiounskontroll installéiert keng Aktualiséierungen automatesch.

<!-- user-guide:license -->
## Lizenz

Eegen MIT-ofgeleet Lizenz, net Standard-MIT. Siichtbaren uklickbare joobox.eu-Link am Footer vun all Buttek behalen; Moduler deelen ee Link.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Auteur an Ënnerstëtzung

Dëse gratis GitHub-Modul huet keng individuell technesch Ënnerstëtzung. Installatioun, Astellungen, Produktiounstester, Aktualiséierungen a Problemléisung si bezuelte Joobox PrestaShop Cloud-Servicer oder mat JOO INTERNET MEDIA LTD ofgemaach.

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
