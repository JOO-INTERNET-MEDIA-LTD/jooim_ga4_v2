# Sledenje e-trgovini

Merite dogodke v trgovini in nakupe s storitvijo Google Analytics 4 na podlagi soglasja analitike.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_ga4_v2` · `1.01.02`

Uporabniški priročnik za regionalne različice; brez pregleda maternega govorca. Dodatne razvojne podrobnosti so v angleški tehnični dokumentaciji.

<!-- user-guide:overview -->
## Pregled

Merjenje obiskov in e-trgovine GA4 glede na soglasje.

<!-- user-guide:features -->
## Glavne funkcije

Samodejni page_view, začetni view_item, view_cart, begin_checkout, količinske razlike in dovoljen purchase. Seznami, izbira, dostava/plačilo zahtevajo adapterje; refund ni izveden.

<!-- user-guide:requirements -->
## Zahteve

Potrebni so skrbnik, delujoča trgovina, JavaScript in kljuke teme. Vsako trgovino nastavite posebej.

<!-- user-guide:platforms -->
## Podprte različice

Cilj: PrestaShop 8.x/9.x. Sintaksa združljiva s PHP 7.4; uporabite PHP, ki ga zahteva vaš PrestaShop, in preverite namestitev.

<!-- user-guide:installation -->
## Namestitev

Varnostno kopirajte in testirajte izven produkcije. Prenesite namestitveni ZIP in SHA256 iz prilog GitHub izdaje, preverite vsoto in naložite z upraviteljem modulov. Ne uporabljajte samodejnega Source code ZIP.

<!-- user-guide:configuration -->
## Nastavitve

Vnesite GA4 Measurement ID G-…, ustrezen vir in neobvezni Debug. Naročila: identiteta transakcije/najmanjši ID. Napredno: kategorije, neobvezni User-ID/izboljšani nakupi; Google/GTM nastavite posebej.

<!-- user-guide:consent -->
## Integracija soglasja

Samodejno: izvorni JOObox ali nedvoumen Cookiebot. Basic blokira neznano/zavrnjeno analitiko; izrecni Advanced je omejena Google izjema. Oglasna soglasja so neodvisna; umik blokira prihodnje nedovoljene dogodke.

<!-- user-guide:usage -->
## Uporaba

Uporabite GA4 DebugView in diagnostiko. Košarica1→2 pošlje quantity 1; dvojna obvestila brez dvojnikov. Vrednosti brez davka; purchase po popustih brez dostave/pakiranja. scroll/user_engagement zbira Google samodejno. Popravek čaka trgovčevo potrditev v DebugView.

<!-- user-guide:verification -->
## Testiranje in preverjanje

Preverite neznano, zavrnjeno, dano, obnovljeno in umaknjeno soglasje; omrežje, shrambo, zneske in ločevanje trgovin. Diagnostika ne dokazuje prejema pri ponudniku.

<!-- user-guide:troubleshooting -->
## Odpravljanje težav

Preverite trgovino, vir soglasja, nastavitve, kljuke, CSP, blokatorje in predpomnilnik. Ne vsiljujte soglasja ali delite ključev/podatkov strank.

<!-- user-guide:limitations -->
## Združljivost in omejitve

Brez splošnega pravnega ali platformnega certifikata. Preizkusite temo, blagajno, optimizacijo, brskalnike in več trgovin. Poslanih podatkov ni mogoče priklicati; čiščenje SDK je odvisno od ponudnika.

<!-- user-guide:faq -->
## Pogosta vprašanja

Ni meritev? Najprej preverite dejansko analitično soglasje. Modul ne nastavlja računov Google/Heureka in ne blokira tujih skript samodejno.

<!-- user-guide:updates -->
## Posodobitve

Varnostno kopirajte, testirajte odobren ZIP in ponovite prevzem. Preverjanje različic ne namešča posodobitev samodejno.

<!-- user-guide:license -->
## Licenca

Lastna licenca na osnovi MIT, ne standardni MIT. V nogi vsake trgovine ohranite vidno povezavo joobox.eu; moduli delijo eno povezavo.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Avtor in podpora

Brezplačni GitHub modul nima individualne tehnične podpore. Namestitev, nastavitve, produkcijski preizkusi, posodobitve in odpravljanje težav so plačljive storitve Joobox PrestaShop Cloud ali dogovorjene z JOO INTERNET MEDIA LTD.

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
