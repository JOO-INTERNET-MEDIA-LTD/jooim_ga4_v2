# E-kaubanduse jälgimine

Mõõtke poesündmusi ja oste Google Analytics 4-ga analüütika nõusoleku alusel.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_ga4_v2` · `1.01.02`

Piirkondlike variantide ühine kasutusjuhend; emakeelse kõneleja kontrolli pole tehtud. Täiendavad arendajadetailid on ingliskeelses tehnilises viites.

<!-- user-guide:overview -->
## Ülevaade

Nõusolekupõhine GA4 külastuste ja e-kaubanduse mõõtmine.

<!-- user-guide:features -->
## Põhifunktsioonid

Automaatsed page_view, esmane view_item, view_cart, begin_checkout, kogusevahed ja lubatud purchase. Loendid, valik, tarne/makse vajavad adaptereid; refund puudub.

<!-- user-guide:requirements -->
## Nõuded

Vajalikud on administraator, töötav pood, JavaScript ja teema hook’id. Seadistage iga pood eraldi.

<!-- user-guide:platforms -->
## Toetatud versioonid

Siht: PrestaShop 8.x/9.x. PHP 7.4-ga ühilduv süntaks; kasutage konkreetsele PrestaShopile sobivat PHP-d ja testige paigaldust.

<!-- user-guide:installation -->
## Paigaldamine

Varundage ja testige katsekeskkonnas. Laadige GitHubi väljalaske manustest paigaldus-ZIP ja SHA256, kontrollige räsi ning laadige moodulihaldurisse. Ärge kasutage automaatset Source code ZIP-i.

<!-- user-guide:configuration -->
## Seadistamine

Sisestage GA4 Measurement ID G-…, õige allikas ja valikuline Debug. Tellimused: tehingutunnus/minimaalne ID. Täpsemalt: kategooriad, valikuline User-ID/täiustatud ostud; Google/GTM seadistage eraldi.

<!-- user-guide:consent -->
## Nõusoleku integreerimine

Automaatne: kohalik JOObox või üheselt tuvastatud Cookiebot. Basic blokeerib tundmatu/keelatud analüütika; selgesõnaline Advanced on piiratud Google’i erand. Reklaaminõusolekud on sõltumatud; tagasivõtmine blokeerib tulevased lubamata sündmused.

<!-- user-guide:usage -->
## Kasutamine

Kasutage GA4 DebugView’d ja diagnostikat. Ostukorv1→2 saadab quantity 1; topeltteated ei tohi sündmusi dubleerida. Summad maksuta; purchase pärast allahindlusi ilma tarne/pakendita. scroll/user_engagement jäävad Google’i automaatseks. Parandus ootab kaupmehe DebugView vastuvõttu.

<!-- user-guide:verification -->
## Testimine ja kontroll

Testige tundmatut, keelatud, antud, taastatud ja tagasi võetud nõusolekut; võrku, salvestust, summasid ja poodide eraldamist. Diagnostika ei tõenda teenusepakkuja vastuvõttu.

<!-- user-guide:troubleshooting -->
## Tõrkeotsing

Kontrollige poodi, nõusolekuallikat, seadeid, hook’e, CSP-d, reklaamiblokeerijaid ja vahemälu. Ärge sundige nõusolekut ega jagage võtmeid/kliendiandmeid.

<!-- user-guide:limitations -->
## Ühilduvus ja piirangud

Üldine õigus- või platvormisertifikaat puudub. Testige teemat, kassat, optimeerimist, brausereid ja mitut poodi. Saadetud andmeid ei saa tagasi kutsuda; SDK puhastus sõltub teenusepakkujast.

<!-- user-guide:faq -->
## Korduvad küsimused

Mõõtmine puudub? Kontrollige esmalt tegelikku analüütikanõusolekut. Moodul ei seadista Google/Heureka kontosid ega blokeeri automaatselt võõraid skripte.

<!-- user-guide:updates -->
## Uuendused

Varundage, testige heakskiidetud ZIP-i ja korrake vastuvõtuteste. Versioonikontroll ei paigalda uuendusi automaatselt.

<!-- user-guide:license -->
## Litsents

Kohandatud MIT-põhine litsents, mitte tavaline MIT. Säilitage iga poe jaluses nähtav klõpsatav joobox.eu link; moodulid jagavad ühte linki.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Autor ja tugi

Tasuta GitHubi moodul ei sisalda individuaalset tehnilist tuge. Paigaldus, seadistus, tootmistestid, uuendused ja tõrkeotsing on tasulised Joobox PrestaShop Cloudi teenused või kokku lepitud JOO INTERNET MEDIA LTD-ga.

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
