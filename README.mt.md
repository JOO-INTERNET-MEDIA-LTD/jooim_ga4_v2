# Traċċar tal-kummerċ elettroniku

Kejjel l-avvenimenti u x-xiri tal-maħżen b'Google Analytics 4 ibbażat fuq il-kunsens tal-analiżi.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_ga4_v2` · `1.01.02`

Gwida komuni għall-varjanti reġjonali; mingħajr reviżjoni minn kelliem nattiv. Id-dettalji tekniċi addizzjonali għall-iżviluppaturi jinsabu fir-referenza Ingliża.

<!-- user-guide:overview -->
## Ħarsa ġenerali

Kejl GA4 taż-żjarat u tal-kummerċ elettroniku skont il-kunsens.

<!-- user-guide:features -->
## Karatteristiċi ewlenin

page_view, view_item inizjali, view_cart, begin_checkout, differenzi fil-kwantità u purchase awtorizzat awtomatiċi. Listi, għażla, tbaħħir/ħlas jeħtieġu adattaturi; refund mhux implimentat.

<!-- user-guide:requirements -->
## Rekwiżiti

Jeħtieġ amministratur, ħanut li jaħdem, JavaScript u hooks tat-tema. Ikkonfigura kull ħanut separatament.

<!-- user-guide:platforms -->
## Verżjonijiet appoġġjati

Mira: PrestaShop 8.x/9.x. Sintassi kompatibbli ma’ PHP 7.4; uża l-PHP meħtieġ mill-PrestaShop tiegħek u ttestja l-installazzjoni.

<!-- user-guide:installation -->
## Installazzjoni

Agħmel kopja u ttestja f’ambjent ta’ prova. Niżżel ZIP tal-installazzjoni u SHA256 mill-annessi tar-rilaxx GitHub, ivverifika s-somma u tella’ mill-maniġer tal-moduli. Tinstallax Source code ZIP awtomatiku.

<!-- user-guide:configuration -->
## Konfigurazzjoni

Daħħal GA4 Measurement ID G-…, is-sors it-tajjeb u Debug fakultattiv. Ordnijiet: identità tat-tranżazzjoni/ID minimu. Avvanzat: kategoriji, User-ID/xiri mtejjeb fakultattiv; Google/GTM separatament.

<!-- user-guide:consent -->
## Integrazzjoni tal-kunsens

Awtomatiku: JOObox nattiv jew Cookiebot ċar. Basic jimblokka analiżi mhux magħrufa/miċħuda; Advanced espliċitu huwa eċċezzjoni Google ristretta. Kunsensi tar-reklami indipendenti; l-irtirar jimblokka avvenimenti futuri mhux awtorizzati.

<!-- user-guide:usage -->
## Użu

Uża GA4 DebugView u dijanjostika. Qoffa1→2 tibgħat quantity 1; notifiki doppji mingħajr avvenimenti doppji. Valuri mingħajr taxxa; purchase wara skontijiet mingħajr tbaħħir/ippakkjar. scroll/user_engagement jibqgħu awtomatiċi Google. It-tiswija tal-qoffa tistenna aċċettazzjoni f’DebugView.

<!-- user-guide:verification -->
## Testijiet u verifika

Ittestja kunsens mhux magħruf, miċħud, mogħti, restawrat u rtirat; netwerk, ħażna, ammonti u separazzjoni tal-ħwienet. Id-dijanjostika ma tipprovax aċċettazzjoni mill-fornitur.

<!-- user-guide:troubleshooting -->
## Soluzzjoni tal-problemi

Iċċekkja ħanut, sors tal-kunsens, settings, hooks, CSP, imblokkaturi u cache. Tisforzax kunsens u taqsamx ċwievet/data tal-klijenti.

<!-- user-guide:limitations -->
## Kompatibbiltà u limitazzjonijiet

Ebda ċertifikazzjoni legali jew tal-pjattaforma ġenerali. Ittestja tema, checkout, ottimizzazzjoni, browsers u multiħanut. Data mibgħuta ma tistax tissejjaħ lura; tindif SDK jiddependi mill-fornitur.

<!-- user-guide:faq -->
## Mistoqsijiet komuni

Ebda kejl? L-ewwel iċċekkja l-kunsens analitiku reali. Il-modulu ma jikkonfigurax kontijiet Google/Heureka u ma jimblokkax skripts oħra awtomatikament.

<!-- user-guide:updates -->
## Aġġornamenti

Agħmel kopja, ittestja ZIP approvat u rrepeti l-aċċettazzjoni. Il-kontroll tal-verżjonijiet ma jinstallax aġġornamenti awtomatikament.

<!-- user-guide:license -->
## Liċenzja

Liċenzja personalizzata derivata minn MIT, mhux MIT standard. Żomm link joobox.eu viżibbli u li tista’ tikklikkja fil-footer ta’ kull ħanut; il-moduli jaqsmu link waħda.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Awtur u appoġġ

Dan il-modulu GitHub b’xejn ma jinkludix appoġġ tekniku individwali. Installazzjoni, konfigurazzjoni, testijiet fil-produzzjoni, aġġornamenti u soluzzjoni tal-problemi huma servizzi mħallsa Joobox PrestaShop Cloud jew miftiehma ma’ JOO INTERNET MEDIA LTD.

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
