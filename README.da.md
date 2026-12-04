# Sporing af e-handel

Mål butiksbegivenheder og køb med Google Analytics 4 baseret på analytisk samtykke.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_ga4_v2` · `1.01.02`

Brugervejledning fælles for regionale varianter; ingen modersmålsrevision. Flere udviklerdetaljer findes i den engelske tekniske reference.

<!-- user-guide:overview -->
## Oversigt

Samtykkestyret GA4-besøgs- og e-handelsmåling.

<!-- user-guide:features -->
## Vigtigste funktioner

Automatisk page_view, første view_item, view_cart, begin_checkout, antalændringer og autoriseret purchase. Lister, valg, fragt/betaling kræver adaptere; refund mangler.

<!-- user-guide:requirements -->
## Krav

Kræver administrator, fungerende butik, JavaScript og tema-hooks. Konfigurer hver butik separat.

<!-- user-guide:platforms -->
## Understøttede versioner

Mål: PrestaShop 8.x/9.x. PHP 7.4-kompatibel syntaks; brug PHP-versionen til din PrestaShop og test installationen.

<!-- user-guide:installation -->
## Installation

Sikkerhedskopiér og test i staging. Hent installations-ZIP og SHA256 fra GitHub-releasebilag, kontrollér hash og upload via moduladministrationen. Brug ikke automatisk Source code ZIP.

<!-- user-guide:configuration -->
## Konfiguration

Indtast GA4 Measurement ID G-…, korrekt kilde og valgfri Debug. Ordrer: transaktionsidentitet/minimum-ID. Avanceret: kategorier, valgfri User-ID/udvidede køb; indstil Google/GTM separat.

<!-- user-guide:consent -->
## Samtykkeintegration

Automatisk: indbygget JOObox eller entydig Cookiebot. Basic blokerer ukendt/afvist analyse; udtrykkeligt Advanced er begrænset Google-undtagelse. Reklamesamtykker er uafhængige; tilbagekaldelse blokerer fremtidige uautoriserede hændelser.

<!-- user-guide:usage -->
## Brug

Brug GA4 DebugView og diagnostik. Kurv1→2 sender quantity 1; dobbelte beskeder må ikke duplikere hændelser. Beløb uden moms; purchase efter rabat uden fragt/indpakning. scroll/user_engagement er fortsat automatiske Google-hændelser. Kurverettelsen afventer forhandlerens DebugView-accept.

<!-- user-guide:verification -->
## Test og kontrol

Test ukendt, afvist, givet, gendannet og tilbagekaldt samtykke; netværk, lager, beløb og butiksadskillelse. Diagnostik beviser ikke leverandørmodtagelse.

<!-- user-guide:troubleshooting -->
## Fejlfinding

Kontrollér butik, samtykkekilde, indstillinger, hooks, CSP, reklameblokering og cache. Tving ikke samtykke; del ikke nøgler/kundedata.

<!-- user-guide:limitations -->
## Kompatibilitet og begrænsninger

Ingen generel juridisk eller platformcertificering. Test tema, checkout, optimering, browsere og multibutik. Sendte data kan ikke tilbagekaldes; SDK-oprydning afhænger af leverandøren.

<!-- user-guide:faq -->
## Ofte stillede spørgsmål

Ingen måling? Kontrollér først det faktiske analysesamtykke. Modulet konfigurerer ikke Google/Heureka-konti og blokerer ikke andre scripts automatisk.

<!-- user-guide:updates -->
## Opdateringer

Sikkerhedskopiér, test den godkendte ZIP og gentag accept. Versionskontrol installerer ikke opdateringer automatisk.

<!-- user-guide:license -->
## Licens

Egen MIT-afledt licens, ikke standard-MIT. Bevar et synligt klikbart joobox.eu-link i hver butiks sidefod; moduler deler ét link.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Forfatter og support

Dette gratis GitHub-modul har ingen individuel teknisk support. Installation, konfiguration, produktionstest, opdateringer og fejlfinding er betalte Joobox PrestaShop Cloud-tjenester eller aftalt med JOO INTERNET MEDIA LTD.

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
