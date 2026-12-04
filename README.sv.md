# Spårning av e-handel

Mät butikshändelser och köp med Google Analytics 4 baserat på analytiskt samtycke.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_ga4_v2` · `1.01.02`

Användarhandbok gemensam för regionala varianter; ingen modersmålsgranskning. Fler utvecklardetaljer finns i den engelska tekniska referensen.

<!-- user-guide:overview -->
## Översikt

Samtyckesstyrd GA4-mätning av besök och e-handel.

<!-- user-guide:features -->
## Huvudfunktioner

Automatisk page_view, första view_item, view_cart, begin_checkout, kvantitetsändringar och behörig purchase. Listor, val, leverans/betalning kräver adaptrar; refund saknas.

<!-- user-guide:requirements -->
## Krav

Kräver administratör, fungerande butik, JavaScript och temahookar. Konfigurera varje butik separat.

<!-- user-guide:platforms -->
## Versioner som stöds

Mål: PrestaShop 8.x/9.x. PHP 7.4-kompatibel syntax; använd PHP-versionen som din PrestaShop kräver och testa installationen.

<!-- user-guide:installation -->
## Installation

Säkerhetskopiera och testa i staging. Hämta installations-ZIP och SHA256 från GitHub-releasebilagor, kontrollera hash och ladda upp via modulhanteraren. Installera inte automatiskt Source code ZIP.

<!-- user-guide:configuration -->
## Konfiguration

Ange GA4 Measurement ID G-…, rätt källa och valfri Debug. Ordrar: transaktionsidentitet/minsta ID. Avancerat: kategorier, valfri User-ID/utökade köp; konfigurera Google/GTM separat.

<!-- user-guide:consent -->
## Samtyckesintegration

Automatiskt: inbyggd JOObox eller entydig Cookiebot. Basic blockerar okänd/nekad analys; uttryckligt Advanced är begränsat Google-undantag. Reklamsamtycken är oberoende; återkallelse blockerar framtida obehöriga händelser.

<!-- user-guide:usage -->
## Användning

Använd GA4 DebugView och diagnostik. Varukorg1→2 skickar quantity 1; dubbla aviseringar utan dubbla händelser. Belopp exklusive skatt; purchase efter rabatt utan frakt/inslagning. scroll/user_engagement förblir automatiska Google-händelser. Korrigeringen väntar på handlarens DebugView-godkännande.

<!-- user-guide:verification -->
## Test och verifiering

Testa okänt, nekat, givet, återställt och återkallat samtycke; nätverk, lagring, belopp och butiksisolering. Diagnostik bevisar inte mottagande hos leverantören.

<!-- user-guide:troubleshooting -->
## Felsökning

Kontrollera butik, samtyckeskälla, inställningar, hookar, CSP, annonsblockerare och cache. Tvinga inte samtycke; dela inte nycklar/kunddata.

<!-- user-guide:limitations -->
## Kompatibilitet och begränsningar

Ingen generell juridisk eller plattformscertifiering. Testa tema, kassa, optimering, webbläsare och multibutik. Skickade data kan inte återtas; SDK-rensning är leverantörsspecifik.

<!-- user-guide:faq -->
## Vanliga frågor

Ingen mätning? Kontrollera först verkligt analyssamtycke. Modulen konfigurerar inte Google/Heureka-konton och blockerar inte andra skript automatiskt.

<!-- user-guide:updates -->
## Uppdateringar

Säkerhetskopiera, testa godkänd ZIP och upprepa acceptans. Versionskontrollen installerar inte uppdateringar automatiskt.

<!-- user-guide:license -->
## Licens

Egen MIT-härledd licens, inte standard-MIT. Behåll synlig klickbar joobox.eu-länk i varje butiks sidfot; moduler delar en länk.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Författare och support

Denna kostnadsfria GitHub-modul saknar individuell teknisk support. Installation, konfiguration, produktionstester, uppdateringar och felsökning är betalda Joobox PrestaShop Cloud-tjänster eller avtalas med JOO INTERNET MEDIA LTD.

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
