# E-Commerce-Tracking

Messen Sie Geschäftsereignisse und Käufe mit Google Analytics 4 basierend auf der Analytics-Einwilligung.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_ga4_v2` · `1.01.02`

Benutzerhandbuch. Regionale Varianten verwenden dieselbe Sprachfassung; keine muttersprachliche Prüfung. Weitere Entwicklerdetails stehen in der englischen technischen Referenz.

<!-- user-guide:overview -->
## Überblick

Einwilligungsabhängige GA4-Besuchs- und E-Commerce-Messung.

<!-- user-guide:features -->
## Hauptfunktionen

Automatische page_view, anfängliche view_item, view_cart, begin_checkout, Warenkorb-Mengendifferenzen und autorisierte purchase. Listen, Auswahl, Versand/Zahlung benötigen Adapter; refund fehlt.

<!-- user-guide:requirements -->
## Voraussetzungen

Administratorzugriff, funktionsfähiger Shop, JavaScript und Theme-Hooks erforderlich. Jeden Multishop getrennt konfigurieren.

<!-- user-guide:platforms -->
## Unterstützte Versionen

Ziel: PrestaShop 8.x/9.x. PHP 7.4-kompatible Syntax; die PHP-Vorgaben der jeweiligen PrestaShop-Version gelten. Installation testen.

<!-- user-guide:installation -->
## Installation

Sichern und im Testshop prüfen. Installations-ZIP und SHA256 aus den GitHub-Release-Anlagen laden, Prüfsumme kontrollieren und im Modulmanager hochladen. Nicht das automatische Source code ZIP installieren.

<!-- user-guide:configuration -->
## Konfiguration

GA4 Measurement ID G-…, passende Einwilligungsquelle und optional Debug eintragen. Bestellungen: Transaktionskennung/Mindest-ID. Erweitert: Kategorien, optional User-ID/erweiterte Käufe; Google/GTM separat konfigurieren.

<!-- user-guide:consent -->
## Einwilligungsintegration

Automatisch: natives JOObox oder eindeutig erkanntes Cookiebot. Basic blockiert unbekannte/verweigerte Analyse; ausdrücklich aktiviertes Advanced ist eine eingeschränkte Google-Ausnahme. Werbeeinwilligungen bleiben unabhängig; Widerruf stoppt künftige unzulässige Ereignisse.

<!-- user-guide:usage -->
## Verwendung

GA4 DebugView und Diagnose nutzen. Warenkorb1→2 sendet quantity 1; doppelte Meldungen dürfen nicht doppelt messen. Werte ohne Steuer; purchase nach Rabatten ohne Versand/Verpackung. scroll/user_engagement bleiben Google-automatisch. Warenkorbreparatur benötigt noch Händlerabnahme in DebugView.

<!-- user-guide:verification -->
## Tests und Prüfung

Unbekannte, verweigerte, erteilte, wiederhergestellte und widerrufene Einwilligung testen; Netzwerk, Speicher, Beträge und Shop-Trennung prüfen. Diagnose bestätigt keinen Anbieterempfang.

<!-- user-guide:troubleshooting -->
## Fehlerbehebung

Shop, Einwilligungsquelle, Einstellungen, Hooks, CSP, Werbeblocker und Cache prüfen. Einwilligung nicht erzwingen; keine Schlüssel oder Kundendaten veröffentlichen.

<!-- user-guide:limitations -->
## Kompatibilität und Grenzen

Keine allgemeine Rechts- oder Plattformzertifizierung. Theme, Checkout, Optimierung, Browser und Multishop testen. Gesendete Daten sind nicht rückholbar; SDK-Bereinigung ist anbieterspezifisch.

<!-- user-guide:faq -->
## Häufige Fragen

Keine Messung? Zuerst tatsächliche Analyse-Einwilligung prüfen. Das Modul konfiguriert keine Google/Heureka-Konten und blockiert keine fremden Skripte automatisch.

<!-- user-guide:updates -->
## Aktualisierungen

Sichern, geprüftes ZIP zunächst testen und Abnahme wiederholen. Die Versionsprüfung installiert keine Updates automatisch.

<!-- user-guide:license -->
## Lizenz

Eigene MIT-abgeleitete Lizenz, keine Standard-MIT. Sichtbaren anklickbaren joobox.eu-Link im Footer jedes Shops behalten; Joobox-Module teilen einen Link.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Autor und Support

Dieses kostenlose GitHub-Modul bietet keinen individuellen technischen Support. Installation, Konfiguration, Produktionstests, Updates und Fehlerbehebung sind kostenpflichtige Joobox-PrestaShop-Cloud-Leistungen oder ausdrücklich mit JOO INTERNET MEDIA LTD vereinbarte Dienste.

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
