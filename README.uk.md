# Відстеження електронної торгівлі

Вимірюйте події в магазині та покупки за допомогою Google Analytics 4 на основі згоди аналітики.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_ga4_v2` · `1.01.02`

Посібник спільний для регіональних варіантів; перевірки носієм мови не було. Додаткові відомості для розробників містить англійська технічна довідка.

<!-- user-guide:overview -->
## Огляд

Вимірювання відвідувань та електронної торгівлі GA4 за згодою.

<!-- user-guide:features -->
## Основні функції

Автоматичні page_view, початковий view_item, view_cart, begin_checkout, зміни кількості й дозволений purchase. Списки, вибір, доставка/оплата потребують адаптерів; refund відсутній.

<!-- user-guide:requirements -->
## Вимоги

Потрібні адміністратор, справний магазин, JavaScript і хуки теми. Налаштовуйте кожен магазин окремо.

<!-- user-guide:platforms -->
## Підтримувані версії

Ціль: PrestaShop 8.x/9.x. Синтаксис сумісний із PHP 7.4; використовуйте PHP для конкретної версії PrestaShop і перевіряйте встановлення.

<!-- user-guide:installation -->
## Встановлення

Створіть резервну копію й тестуйте окремо. Завантажте інсталяційний ZIP та SHA256 із вкладень GitHub, перевірте суму й установіть через менеджер модулів. Не використовуйте автоматичний Source code ZIP.

<!-- user-guide:configuration -->
## Налаштування

Введіть GA4 Measurement ID G-…, відповідне джерело й необов’язковий Debug. Замовлення: ідентифікатор транзакції/мінімальний ID. Додатково: категорії, необов’язкові User-ID/розширені покупки; Google/GTM налаштуйте окремо.

<!-- user-guide:consent -->
## Інтеграція згоди

Автоматично: вбудований JOObox або однозначний Cookiebot. Basic блокує невідому/відхилену аналітику; явний Advanced є обмеженим винятком Google. Рекламні згоди незалежні; відкликання блокує майбутні недозволені події.

<!-- user-guide:usage -->
## Використання

Використовуйте GA4 DebugView і діагностику. Кошик1→2 надсилає quantity 1; подвійні сповіщення без дублів. Суми без податків; purchase після знижок без доставки/пакування. scroll/user_engagement збирає Google автоматично. Виправлення кошика очікує приймання в DebugView.

<!-- user-guide:verification -->
## Тестування та перевірка

Перевірте невідому, відхилену, надану, відновлену й відкликану згоду; мережу, сховище, суми та ізоляцію магазинів. Діагностика не доводить прийняття постачальником.

<!-- user-guide:troubleshooting -->
## Усунення несправностей

Перевірте магазин, джерело згоди, налаштування, хуки, CSP, блокувальники й кеш. Не примушуйте згоду й не публікуйте ключі/дані клієнтів.

<!-- user-guide:limitations -->
## Сумісність та обмеження

Немає загальної правової чи платформної сертифікації. Перевірте тему, оформлення, оптимізатори, браузери й мультимагазин. Надіслані дані неможливо відкликати; очищення SDK залежить від постачальника.

<!-- user-guide:faq -->
## Поширені запитання

Немає вимірювання? Спочатку перевірте справжню аналітичну згоду. Модуль не налаштовує облікові записи Google/Heureka й не блокує сторонні скрипти автоматично.

<!-- user-guide:updates -->
## Оновлення

Зробіть копію, протестуйте погоджений ZIP і повторіть приймання. Перевірка версій не встановлює оновлення автоматично.

<!-- user-guide:license -->
## Ліцензія

Власна ліцензія на основі MIT, не стандартна MIT. Збережіть видиме активне посилання joobox.eu внизу кожного магазину; модулі використовують одне посилання.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Автор і підтримка

Безкоштовний модуль GitHub не включає індивідуальну технічну підтримку. Встановлення, налаштування, виробничі тести, оновлення й усунення проблем є платними послугами Joobox PrestaShop Cloud або погоджуються з JOO INTERNET MEDIA LTD.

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
