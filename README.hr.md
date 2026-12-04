# Praćenje e-trgovine

Mjerite događaje u trgovini i kupnje s Google Analytics 4 na temelju pristanka za analitiku.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_ga4_v2` · `1.01.02`

Korisnički vodič zajednički regionalnim inačicama; bez provjere izvornog govornika. Dodatni razvojni detalji nalaze se u engleskoj tehničkoj dokumentaciji.

<!-- user-guide:overview -->
## Pregled

GA4 mjerenje posjeta i e-trgovine prema privoli.

<!-- user-guide:features -->
## Glavne značajke

Automatski page_view, početni view_item, view_cart, begin_checkout, razlike količina i ovlašteni purchase. Popisi, odabir, dostava/plaćanje traže adaptere; refund nije implementiran.

<!-- user-guide:requirements -->
## Zahtjevi

Potrebni su administrator, ispravna trgovina, JavaScript i hookovi teme. Svaku trgovinu postavite zasebno.

<!-- user-guide:platforms -->
## Podržane verzije

Cilj: PrestaShop 8.x/9.x. Sintaksa kompatibilna s PHP 7.4; koristite PHP koji zahtijeva vaš PrestaShop i provjerite instalaciju.

<!-- user-guide:installation -->
## Instalacija

Izradite sigurnosnu kopiju i testirajte izvan produkcije. Preuzmite instalacijski ZIP i SHA256 iz priloga GitHub izdanja, provjerite sažetak i učitajte kroz upravitelj modula. Ne koristite automatski Source code ZIP.

<!-- user-guide:configuration -->
## Postavke

Unesite GA4 Measurement ID G-…, odgovarajući izvor i neobvezni Debug. Narudžbe: identitet transakcije/minimalni ID. Napredno: kategorije, neobvezni User-ID/poboljšane kupnje; Google/GTM postavite zasebno.

<!-- user-guide:consent -->
## Integracija privole

Automatski: izvorni JOObox ili nedvosmisleni Cookiebot. Basic blokira nepoznatu/odbijenu analitiku; izričiti Advanced ograničena je Google iznimka. Oglasne privole neovisne su; povlačenje blokira buduće neovlaštene događaje.

<!-- user-guide:usage -->
## Upotreba

Koristite GA4 DebugView i dijagnostiku. Košarica1→2 šalje quantity 1; dvostruke obavijesti bez duplikata. Vrijednosti bez poreza; purchase nakon popusta bez dostave/pakiranja. scroll/user_engagement prikuplja Google automatski. Ispravak čeka trgovčev prihvat u DebugView.

<!-- user-guide:verification -->
## Testiranje i provjera

Testirajte nepoznatu, odbijenu, danu, obnovljenu i povučenu privolu; mrežu, pohranu, iznose i odvajanje trgovina. Dijagnostika ne dokazuje prihvat pružatelja.

<!-- user-guide:troubleshooting -->
## Rješavanje problema

Provjerite trgovinu, izvor privole, postavke, hookove, CSP, blokatore i predmemoriju. Ne prisiljavajte privolu i ne dijelite ključeve/podatke kupaca.

<!-- user-guide:limitations -->
## Kompatibilnost i ograničenja

Nema opće pravne ni platformske certifikacije. Testirajte temu, naplatu, optimizacije, preglednike i više trgovina. Poslane podatke nije moguće povući; čišćenje SDK-a ovisi o pružatelju.

<!-- user-guide:faq -->
## Česta pitanja

Nema mjerenja? Najprije provjerite stvarnu analitičku privolu. Modul ne postavlja račune Google/Heureka niti automatski blokira tuđe skripte.

<!-- user-guide:updates -->
## Ažuriranja

Izradite kopiju, testirajte odobreni ZIP i ponovite prihvat. Provjera verzija ne instalira ažuriranja automatski.

<!-- user-guide:license -->
## Licenca

Vlastita licenca izvedena iz MIT-a, ne standardni MIT. Zadržite vidljivu poveznicu joobox.eu u podnožju svake trgovine; moduli dijele jednu poveznicu.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Autor i podrška

Besplatni GitHub modul nema pojedinačnu tehničku podršku. Instalacija, postavke, produkcijski testovi, ažuriranja i rješavanje problema plaćene su usluge Joobox PrestaShop Cloud ili dogovorene s JOO INTERNET MEDIA LTD.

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
