# El. prekybos stebėjimas

Įvertinkite parduotuvės įvykius ir pirkimus naudodami „Google Analytics 4“, remdamiesi analitikos sutikimu.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_ga4_v2` · `1.01.02`

Regioniniams variantams bendras naudotojo vadovas; gimtakalbio patikra neatlikta. Papildoma kūrėjų informacija pateikta angliškoje techninėje nuorodoje.

<!-- user-guide:overview -->
## Apžvalga

GA4 apsilankymų ir el. prekybos matavimas pagal sutikimą.

<!-- user-guide:features -->
## Pagrindinės funkcijos

Automatiniai page_view, pradinis view_item, view_cart, begin_checkout, kiekio skirtumai ir leistinas purchase. Sąrašams, pasirinkimui, pristatymui/mokėjimui reikia adapterių; refund nėra.

<!-- user-guide:requirements -->
## Reikalavimai

Reikia administratoriaus, veikiančios parduotuvės, JavaScript ir temos kablių. Kiekvieną parduotuvę konfigūruokite atskirai.

<!-- user-guide:platforms -->
## Palaikomos versijos

Tikslas: PrestaShop 8.x/9.x. Su PHP 7.4 suderinama sintaksė; naudokite konkrečiam PrestaShop reikalingą PHP ir patikrinkite diegimą.

<!-- user-guide:installation -->
## Diegimas

Sukurkite kopiją ir testuokite bandomojoje aplinkoje. Atsisiųskite diegimo ZIP ir SHA256 iš GitHub laidos priedų, patikrinkite sumą ir įkelkite per modulių valdymą. Nenaudokite automatinio Source code ZIP.

<!-- user-guide:configuration -->
## Konfigūracija

Įveskite GA4 Measurement ID G-…, tinkamą šaltinį ir neprivalomą Debug. Užsakymai: operacijos tapatybė/minimalus ID. Išplėstiniai: kategorijos, neprivalomi User-ID/patobulinti pirkimai; Google/GTM atskirai.

<!-- user-guide:consent -->
## Sutikimo integracija

Automatiškai: savasis JOObox arba aiškus Cookiebot. Basic blokuoja nežinomą/atmestą analitiką; aiškus Advanced yra ribota Google išimtis. Reklamos sutikimai nepriklausomi; atšaukimas blokuoja būsimus neleistinus įvykius.

<!-- user-guide:usage -->
## Naudojimas

Naudokite GA4 DebugView ir diagnostiką. Krepšelis1→2 siunčia quantity 1; dvigubi pranešimai be įvykių dubliavimo. Sumos be mokesčių; purchase po nuolaidų be pristatymo/pakavimo. scroll/user_engagement lieka automatiniai Google. Pataisa laukia pardavėjo DebugView priėmimo.

<!-- user-guide:verification -->
## Testavimas ir patikra

Tikrinkite nežinomą, atmestą, suteiktą, atkurtą ir atšauktą sutikimą; tinklą, saugyklą, sumas ir parduotuvių izoliavimą. Diagnostika neįrodo tiekėjo priėmimo.

<!-- user-guide:troubleshooting -->
## Trikčių šalinimas

Patikrinkite parduotuvę, sutikimo šaltinį, nustatymus, kablius, CSP, reklamų blokavimą ir podėlį. Neverskite sutikti ir neskelbkite raktų/klientų duomenų.

<!-- user-guide:limitations -->
## Suderinamumas ir apribojimai

Nėra visuotinio teisinio ar platformos sertifikavimo. Testuokite temą, atsiskaitymą, optimizavimą, naršykles ir kelias parduotuves. Išsiųstų duomenų neatsiimsite; SDK valymas priklauso nuo tiekėjo.

<!-- user-guide:faq -->
## Dažni klausimai

Nėra matavimų? Pirmiausia patikrinkite tikrąjį analitikos sutikimą. Modulis nekonfigūruoja Google/Heureka paskyrų ir automatiškai neblokuoja svetimų scenarijų.

<!-- user-guide:updates -->
## Atnaujinimai

Kopijuokite, testuokite patvirtintą ZIP ir pakartokite priėmimą. Versijų tikrinimas automatiškai nediegia atnaujinimų.

<!-- user-guide:license -->
## Licencija

Individuali MIT pagrindu sukurta licencija, ne standartinė MIT. Kiekvienos parduotuvės apačioje išlaikykite matomą paspaudžiamą joobox.eu nuorodą; moduliai dalijasi viena nuoroda.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Autorius ir pagalba

Nemokamas GitHub modulis neteikia individualios techninės pagalbos. Diegimas, konfigūracija, gamybiniai testai, atnaujinimai ir trikčių šalinimas yra mokamos Joobox PrestaShop Cloud paslaugos arba sutartos su JOO INTERNET MEDIA LTD.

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
