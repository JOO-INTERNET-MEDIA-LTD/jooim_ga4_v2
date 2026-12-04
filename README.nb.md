# Sporing av netthandel

Mål butikkhendelser og kjøp med Google Analytics 4 basert på analytisk samtykke.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_ga4_v2` · `1.01.02`

Brukerveiledning felles for regionale varianter; ikke morsmålsvurdert. Norsk no/nn viser til bokmål, ikke egen nynorsk oversettelse. Flere utviklerdetaljer finnes i engelsk teknisk referanse.

<!-- user-guide:overview -->
## Oversikt

Samtykkestyrt GA4-måling av besøk og netthandel.

<!-- user-guide:features -->
## Hovedfunksjoner

Automatisk page_view, første view_item, view_cart, begin_checkout, antallsforskjeller og autorisert purchase. Lister, valg, frakt/betaling trenger adaptere; refund mangler.

<!-- user-guide:requirements -->
## Krav

Krever administrator, fungerende butikk, JavaScript og temahooker. Konfigurer hver butikk separat.

<!-- user-guide:platforms -->
## Støttede versjoner

Mål: PrestaShop 8.x/9.x. PHP 7.4-kompatibel syntaks; bruk PHP som din PrestaShop-versjon krever og test installasjonen.

<!-- user-guide:installation -->
## Installasjon

Sikkerhetskopier og test i staging. Last ned installasjons-ZIP og SHA256 fra GitHub-utgivelsesvedlegg, kontroller hash og last opp i modulbehandleren. Ikke installer automatisk Source code ZIP.

<!-- user-guide:configuration -->
## Konfigurasjon

Angi GA4 Measurement ID G-…, riktig kilde og valgfri Debug. Ordrer: transaksjonsidentitet/minimum-ID. Avansert: kategorier, valgfri User-ID/utvidede kjøp; sett opp Google/GTM separat.

<!-- user-guide:consent -->
## Samtykkeintegrasjon

Automatisk: innebygd JOObox eller entydig Cookiebot. Basic blokkerer ukjent/avslått analyse; uttrykkelig Advanced er begrenset Google-unntak. Reklamesamtykker er uavhengige; tilbaketrekking blokkerer fremtidige uautoriserte hendelser.

<!-- user-guide:usage -->
## Bruk

Bruk GA4 DebugView og diagnostikk. Handlekurv1→2 sender quantity 1; doble varsler uten doble hendelser. Verdier uten skatt; purchase etter rabatt uten frakt/innpakking. scroll/user_engagement forblir automatiske Google-hendelser. Kurvrettelsen venter på forhandlerens DebugView-akseptanse.

<!-- user-guide:verification -->
## Testing og kontroll

Test ukjent, avslått, gitt, gjenopprettet og trukket samtykke; nettverk, lagring, beløp og butikkisolasjon. Diagnostikk beviser ikke leverandørmottak.

<!-- user-guide:troubleshooting -->
## Feilsøking

Kontroller butikk, samtykkekilde, innstillinger, hooker, CSP, annonseblokkering og hurtigbuffer. Ikke tving samtykke eller del nøkler/kundedata.

<!-- user-guide:limitations -->
## Kompatibilitet og begrensninger

Ingen generell juridisk eller plattformsertifisering. Test tema, kasse, optimalisering, nettlesere og multibutikk. Sendte data kan ikke tilbakekalles; SDK-opprydding er leverandørspesifikk.

<!-- user-guide:faq -->
## Vanlige spørsmål

Ingen måling? Kontroller først faktisk analysesamtykke. Modulen konfigurerer ikke Google/Heureka-kontoer og blokkerer ikke andre skript automatisk.

<!-- user-guide:updates -->
## Oppdateringer

Sikkerhetskopier, test godkjent ZIP og gjenta akseptanse. Versjonskontroll installerer ikke oppdateringer automatisk.

<!-- user-guide:license -->
## Lisens

Egen MIT-avledet lisens, ikke standard-MIT. Behold synlig klikkbar joobox.eu-lenke i hver butikks bunntekst; moduler deler én lenke.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Forfatter og støtte

Denne gratis GitHub-modulen har ikke individuell teknisk støtte. Installasjon, konfigurasjon, produksjonstester, oppdateringer og feilsøking er betalte Joobox PrestaShop Cloud-tjenester eller avtalt med JOO INTERNET MEDIA LTD.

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
