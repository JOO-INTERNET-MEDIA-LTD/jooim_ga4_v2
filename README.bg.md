# Проследяване на електронната търговия

Измервайте събития и покупки в магазина с Google Analytics 4 въз основа на съгласие за анализ.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_ga4_v2` · `1.01.02`

Ръководство, общо за регионалните варианти; без проверка от носител на езика. Допълнителни технически подробности има на английски.

<!-- user-guide:overview -->
## Общ преглед

GA4 измерване на посещения и електронна търговия според съгласието.

<!-- user-guide:features -->
## Основни функции

Автоматични page_view, начален view_item, view_cart, begin_checkout, разлики в количествата и разрешен purchase. Списъци, избор, доставка/плащане изискват адаптери; refund липсва.

<!-- user-guide:requirements -->
## Изисквания

Нужни са администратор, работещ магазин, JavaScript и куки на темата. Настройвайте всеки магазин отделно.

<!-- user-guide:platforms -->
## Поддържани версии

Цел: PrestaShop 8.x/9.x. Синтаксисът е съвместим с PHP 7.4; използвайте PHP за конкретния PrestaShop и тествайте инсталацията.

<!-- user-guide:installation -->
## Инсталиране

Архивирайте и тествайте в тестова среда. Изтеглете инсталационния ZIP и SHA256 от приложенията на GitHub, проверете сумата и качете през управлението на модули. Не използвайте автоматичния Source code ZIP.

<!-- user-guide:configuration -->
## Настройки

Въведете GA4 Measurement ID G-…, съответен източник и незадължителен Debug. Поръчки: идентичност на транзакция/минимален ID. Разширени: категории, User-ID/разширени покупки по избор; настройте Google/GTM отделно.

<!-- user-guide:consent -->
## Интеграция на съгласието

Автоматично: вграден JOObox или еднозначен Cookiebot. Basic блокира неизвестен/отказан анализ; изричният Advanced е ограничено изключение Google. Рекламните съгласия са независими; оттеглянето блокира бъдещи неразрешени събития.

<!-- user-guide:usage -->
## Употреба

Използвайте GA4 DebugView и диагностика. Количка1→2 изпраща quantity 1; двойните известия без дубли. Стойности без данък; purchase след отстъпки без доставка/опаковане. scroll/user_engagement се събират автоматично от Google. Поправката чака приемане в DebugView.

<!-- user-guide:verification -->
## Тестове и проверка

Проверете неизвестно, отказано, дадено, възстановено и оттеглено съгласие; мрежа, хранилище, суми и изолация на магазини. Диагностиката не доказва приемане от доставчика.

<!-- user-guide:troubleshooting -->
## Отстраняване на проблеми

Проверете магазин, източник на съгласие, настройки, куки, CSP, блокиране на реклами и кеш. Не налагайте съгласие и не споделяйте ключове/клиентски данни.

<!-- user-guide:limitations -->
## Съвместимост и ограничения

Няма общ правен или платформен сертификат. Тествайте тема, поръчки, оптимизация, браузъри и мултимагазин. Изпратените данни не могат да се оттеглят; почистването на SDK зависи от доставчика.

<!-- user-guide:faq -->
## Често задавани въпроси

Няма измерване? Първо проверете реалното аналитично съгласие. Модулът не настройва акаунти Google/Heureka и не блокира автоматично чужди скриптове.

<!-- user-guide:updates -->
## Актуализации

Архивирайте, тествайте одобрен ZIP и повторете приемането. Проверката на версии не инсталира автоматично актуализации.

<!-- user-guide:license -->
## Лиценз

Собствен лиценз на основата на MIT, не стандартен MIT. Запазете видимата активна връзка joobox.eu в долната част на всеки магазин; модулите споделят една връзка.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Автор и поддръжка

Безплатният GitHub модул няма индивидуална техническа поддръжка. Инсталация, конфигурация, производствени тестове, актуализации и отстраняване на проблеми са платени услуги Joobox PrestaShop Cloud или договорени с JOO INTERNET MEDIA LTD.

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
