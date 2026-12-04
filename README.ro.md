# Urmărirea comerțului electronic

Măsurați evenimentele din magazin și achizițiile cu Google Analytics 4 pe baza consimțământului de analiză.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_ga4_v2` · `1.01.02`

Ghid comun variantelor regionale; fără revizuire de către vorbitor nativ. Referința tehnică engleză conține detalii suplimentare pentru dezvoltatori.

<!-- user-guide:overview -->
## Prezentare

Măsurare GA4 a vizitelor și comerțului electronic în funcție de consimțământ.

<!-- user-guide:features -->
## Funcții principale

Automate: page_view, view_item inițial, view_cart, begin_checkout, diferențe de cantitate și purchase autorizat. Listele, selecția, livrarea/plata necesită adaptoare; refund lipsește.

<!-- user-guide:requirements -->
## Cerințe

Necesită administrator, magazin funcțional, JavaScript și hook-uri ale temei. Configurați fiecare magazin separat.

<!-- user-guide:platforms -->
## Versiuni acceptate

Țintă: PrestaShop 8.x/9.x. Sintaxă compatibilă PHP 7.4; utilizați PHP cerut de versiunea PrestaShop și testați instalarea.

<!-- user-guide:installation -->
## Instalare

Faceți copie și testați în staging. Descărcați ZIP de instalare și SHA256 din anexele GitHub, verificați suma și încărcați prin managerul modulelor. Nu instalați Source code ZIP automat.

<!-- user-guide:configuration -->
## Configurare

Introduceți GA4 Measurement ID G-…, sursa potrivită și Debug opțional. Comenzi: identitate tranzacție/ID minim. Avansat: categorii, User-ID/achiziții îmbunătățite opționale; Google/GTM separat.

<!-- user-guide:consent -->
## Integrarea consimțământului

Automat: JOObox nativ sau Cookiebot neechivoc. Basic blochează analiza necunoscută/refuzată; Advanced explicit este excepție Google limitată. Acordurile publicitare sunt independente; retragerea blochează evenimente viitoare neautorizate.

<!-- user-guide:usage -->
## Utilizare

Folosiți GA4 DebugView și diagnosticul. Coș1→2 trimite quantity 1; notificări duble fără duplicări. Valori fără taxe; purchase după reduceri fără transport/ambalare. scroll/user_engagement rămân automate Google. Corecția coșului așteaptă acceptarea comerciantului în DebugView.

<!-- user-guide:verification -->
## Testare și verificare

Testați consimțământ necunoscut, refuzat, acordat, restaurat și retras; rețea, stocare, sume și izolarea magazinelor. Diagnosticul nu dovedește acceptarea furnizorului.

<!-- user-guide:troubleshooting -->
## Depanare

Verificați magazinul, sursa consimțământului, setările, hook-urile, CSP, blocatoarele și cache-ul. Nu forțați consimțământul și nu divulgați chei/date clienți.

<!-- user-guide:limitations -->
## Compatibilitate și limite

Fără certificare juridică sau universală a platformei. Testați tema, finalizarea comenzii, optimizarea, browserele și multimagazinul. Datele trimise nu pot fi retrase; curățarea SDK depinde de furnizor.

<!-- user-guide:faq -->
## Întrebări frecvente

Nu măsoară? Verificați întâi consimțământul analitic real. Modulul nu configurează conturi Google/Heureka și nu blochează automat scripturi străine.

<!-- user-guide:updates -->
## Actualizări

Faceți copie, testați ZIP aprobat și repetați acceptarea. Verificarea versiunilor nu instalează automat actualizări.

<!-- user-guide:license -->
## Licență

Licență proprie derivată din MIT, nu MIT standard. Păstrați linkul joobox.eu vizibil și accesibil în subsolul fiecărui magazin; modulele partajează un link.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Autor și asistență

Modulul GitHub gratuit nu include suport tehnic individual. Instalarea, configurarea, testele productive, actualizările și depanarea sunt servicii plătite Joobox PrestaShop Cloud sau convenite cu JOO INTERNET MEDIA LTD.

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
