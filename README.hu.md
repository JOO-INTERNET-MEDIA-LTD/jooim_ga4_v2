# E-kereskedelmi követés

Mérje az áruházi eseményeket és vásárlásokat a Google Analytics 4 segítségével az analitikai hozzájárulás alapján.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_ga4_v2` · `1.01.02`

A területi változatok közös felhasználói útmutatója; anyanyelvi ellenőrzés nem történt. További fejlesztői részletek az angol műszaki leírásban.

<!-- user-guide:overview -->
## Áttekintés

Hozzájárulásalapú GA4 látogatás- és e-kereskedelmi mérés.

<!-- user-guide:features -->
## Fő funkciók

Automatikus page_view, kezdeti view_item, view_cart, begin_checkout, mennyiségi eltérések és engedélyezett purchase. Listák, kiválasztás, szállítás/fizetés adaptert igényel; refund nincs.

<!-- user-guide:requirements -->
## Követelmények

Rendszergazda, működő áruház, JavaScript és témahookok szükségesek. Minden áruházat külön állítson be.

<!-- user-guide:platforms -->
## Támogatott verziók

Cél: PrestaShop 8.x/9.x. PHP 7.4-kompatibilis szintaxis; a PrestaShop-verzióhoz előírt PHP-t használja és tesztelje a telepítést.

<!-- user-guide:installation -->
## Telepítés

Készítsen mentést és teszteljen tesztkörnyezetben. Töltse le a telepítő ZIP-et és SHA256-ot a GitHub kiadási mellékleteiből, ellenőrizze az összeget és töltse fel a modulkezelőben. Ne az automatikus Source code ZIP-et használja.

<!-- user-guide:configuration -->
## Beállítások

Adja meg a GA4 Measurement ID G-… értéket, megfelelő forrást és választható Debug módot. Rendelések: tranzakcióazonosító/minimális ID. Haladó: kategóriák, választható User-ID/bővített vásárlások; Google/GTM külön beállítandó.

<!-- user-guide:consent -->
## Hozzájárulás integrációja

Automatikus: natív JOObox vagy egyértelmű Cookiebot. Basic blokkolja az ismeretlen/elutasított analitikát; kifejezett Advanced korlátozott Google-kivétel. Reklámhozzájárulások függetlenek; visszavonás blokkolja a jövőbeli jogosulatlan eseményeket.

<!-- user-guide:usage -->
## Használat

Használjon GA4 DebugView-t és diagnosztikát. Kosár1→2 quantity 1 értéket küld; dupla értesítésből nincs dupla esemény. Értékek adó nélkül; purchase kedvezmények után szállítás/csomagolás nélkül. scroll/user_engagement Google-automatikus. A kosárjavítás kereskedői DebugView-elfogadásra vár.

<!-- user-guide:verification -->
## Tesztelés és ellenőrzés

Tesztelje az ismeretlen, elutasított, megadott, visszaállított és visszavont hozzájárulást; hálózatot, tárolást, összegeket és áruházak elkülönítését. A diagnosztika nem bizonyít szolgáltatói átvételt.

<!-- user-guide:troubleshooting -->
## Hibaelhárítás

Ellenőrizze az áruházat, hozzájárulásforrást, beállításokat, hookokat, CSP-t, blokkolókat és gyorsítótárat. Ne kényszerítsen hozzájárulást, ne osszon meg kulcsot/ügyféladatot.

<!-- user-guide:limitations -->
## Kompatibilitás és korlátok

Nincs általános jogi vagy platformtanúsítás. Tesztelje a témát, pénztárat, optimalizálást, böngészőket és többáruházas működést. Elküldött adatok nem vonhatók vissza; SDK-tisztítás szolgáltatófüggő.

<!-- user-guide:faq -->
## Gyakori kérdések

Nincs mérés? Először a tényleges analitikai hozzájárulást ellenőrizze. A modul nem állít be Google/Heureka-fiókokat és nem blokkol más szkripteket automatikusan.

<!-- user-guide:updates -->
## Frissítések

Mentsen, tesztelje a jóváhagyott ZIP-et és ismételje meg az átvételt. A verzióellenőrzés nem telepít automatikusan frissítést.

<!-- user-guide:license -->
## Licenc

Egyedi MIT-alapú licenc, nem szabványos MIT. Minden áruház láblécében tartsa meg a látható kattintható joobox.eu-hivatkozást; a modulok egy közös linket használnak.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Szerző és támogatás

Az ingyenes GitHub-modulhoz nincs egyéni műszaki támogatás. Telepítés, beállítás, éles tesztelés, frissítés és hibaelhárítás fizetős Joobox PrestaShop Cloud-szolgáltatás vagy a JOO INTERNET MEDIA LTD-vel egyeztetett szolgáltatás.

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
