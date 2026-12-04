# Ecommerce Tracking

Measure store events and purchases with Google Analytics 4 based on analytics consent.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_ga4_v2` · `1.01.02`

User guide. Regional variants share this language guide; no native-speaker review is claimed. The English technical reference below contains additional developer details.

<!-- user-guide:overview -->
## Overview

Consent-aware GA4 visits and ecommerce measurement.

<!-- user-guide:features -->
## Main features

Automatic page_view, initial view_item, view_cart, begin_checkout, cart quantity deltas and authorized purchase. Product-list, selection, shipping and payment events require adapters; refunds are not implemented.

<!-- user-guide:requirements -->
## Requirements

Administrator access, a working shop, JavaScript and the theme hooks are required. Configure each multishop store separately.

<!-- user-guide:platforms -->
## Supported versions

Target: PrestaShop 8.x and 9.x. Runtime syntax is PHP 7.4-compatible; use the PHP version supported by your exact PrestaShop release. Test the actual installation.

<!-- user-guide:installation -->
## Installation

Back up and test on staging. Download the installation ZIP and SHA256 from GitHub release assets, verify the checksum and upload through Module Manager. Do not install the automatic Source code ZIP.

<!-- user-guide:configuration -->
## Configuration

Enter GA4 Measurement ID G-…, choose the matching consent source and optional Debug mode. Orders: transaction identity and minimum order ID. Advanced: categories, opt-in User-ID and enhanced purchases; configure the Google/GTM side separately.

<!-- user-guide:consent -->
## Consent integration

Automatic selection uses native JOObox or unambiguous Cookiebot. Basic blocks unknown/denied analytics; explicit Advanced is a restricted Google exception. Advertising grants stay independent; withdrawal blocks future unauthorized events.

<!-- user-guide:usage -->
## Usage

Use GA4 DebugView and local diagnostics. Cart 1→2 sends quantity 1; dual notifications must not duplicate events. Values exclude tax; purchase excludes shipping/wrapping after discounts. scroll and user_engagement remain Google automatic. The cart fix still needs merchant DebugView acceptance.

<!-- user-guide:verification -->
## Testing and verification

Test unknown, denied, granted, restored and withdrawn consent; inspect actual network requests and browser storage. Check product/order amounts and two-shop isolation. Diagnostics do not prove vendor acceptance.

<!-- user-guide:troubleshooting -->
## Troubleshooting

Check the selected shop, consent source, saved settings, theme hooks, CSP, ad blockers and caches. Never force consent or share keys/customer data in diagnostic output.

<!-- user-guide:limitations -->
## Compatibility and limitations

No blanket legal or platform certification. Test themes, checkout, cache optimizers, browsers and multishop. Already transmitted data cannot be recalled; external SDK cleanup needs vendor-specific handling.

<!-- user-guide:faq -->
## Frequently asked questions

No tracking? Check actual analytics consent first. Installing a module does not configure Google/Heureka accounts or automatically block unrelated scripts.

<!-- user-guide:updates -->
## Updates

Back up, install a reviewed release ZIP on staging and repeat acceptance checks. The update panel checks metadata; it does not install updates automatically.

<!-- user-guide:license -->
## License

Custom MIT-derived license, not standard MIT. Retain the visible clickable joobox.eu footer credit in every shop; installed Joobox modules share one credit.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Author and support

This free GitHub module has no individual technical support. Installation, configuration, production testing, updates and troubleshooting are paid Joobox PrestaShop Cloud services or services expressly agreed with JOO INTERNET MEDIA LTD.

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

<a id="technical-reference"></a>

<!-- preserved-technical-reference -->

# Ecommerce Tracking

Measure storefront visits and ecommerce activity with shop-specific GA4 configuration and explicit analytics consent.

| | |
| --- | --- |
| Module | `jooim_ga4_v2` |
| Version | `1.01.01` |
| Target platforms | PrestaShop 8.x and 9.x |
| PHP | 7.4-compatible module syntax; use the PHP version required by your PrestaShop release |
| Author | JOO INTERNET MEDIA LTD |
| License | [Joobox Module License 1.0](LICENSE), a custom MIT-derived license |

## Features

- Separate Measurement ID, analytics settings and debug mode for each shop in a multishop installation.
- Google tag loading blocked until an integrated consent manager explicitly grants analytics consent.
- Consent Mode v2 updates, with analytics and advertising consent handled separately.
- Browser Do Not Track and Global Privacy Control respected even when analytics consent is granted.
- Product views, cart views, checkout entry, AJAX cart additions/removals and order-confirmation purchases.
- Product combination identifiers, tax-exclusive ecommerce prices and the relevant cart or order currency.
- Purchase deduplication within a browser tab and stable transaction identifiers containing the shop and order IDs.
- Integration API for additional product-list, shipping, payment and wishlist events.
- English base text and 38 locale catalogues, including regional variants.
- Joobox support links, manual GitHub release checks and frontend footer attribution linking to [joobox.eu](https://joobox.eu/).

## Installation

1. Download the installation ZIP from the assets of a [GitHub release](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_ga4_v2/releases). **Do not use GitHub's automatic “Source code ZIP”.** If no installation asset is published, build one from the source using the instructions below.
2. Verify the ZIP against its accompanying SHA-256 file.
3. Upload the ZIP through **Modules → Module Manager → Upload a module** in PrestaShop, then install it.
4. In multishop mode, select one shop before opening the module configuration.
5. Enter that shop's GA4 Measurement ID (`G-…`), enable analytics and save the settings. Repeat for each shop.
6. Connect your cookie banner or consent management platform using the consent API below. **Tracking remains blocked without this integration.**
7. Review other analytics modules, GTM tags and GA4 Enhanced Measurement settings to avoid duplicate events or unintended collection of sensitive data.
8. Enable debug mode temporarily, validate events in Google Tag Assistant and GA4 DebugView, then disable debug mode before normal operation.

The installation ZIP contains a single `jooim_ga4_v2/` directory with `jooim_ga4_v2.php` inside it. Test installation and configuration on a staging shop first. The storefront theme must render `displayFooter`; purchase tracking also requires the order-confirmation hook.

## Configuration and consent

Settings are grouped into Measurement, Orders and Advanced tabs, with a shared explicit Save action. Measurement includes enablement, Measurement ID, debug mode, consent provider and product category mode. Orders includes transaction identifiers and a minimum internal order ID. Advanced contains opt-in User-ID and enhanced purchase conversions. Configuration changes require module-edit permission and access to the selected shop. Group-wide and all-shop configuration are not supported.

With `jooim_cookie_banner` 1.1.0 or newer enabled, integration is automatic: the banner owns Google defaults and updates, and this module reads its effective signals. Both initial consent and later decisions work regardless of script initialization order. An expected but missing banner API keeps tracking blocked; legacy flags cannot override the banner.

The banner defaults to Basic mode. Its explicit Advanced setting enables restricted Google page and ecommerce measurement while analytics storage is denied. This module does not access sessionStorage or fetch cart snapshots before analytics consent. GPC/DNT still block its Google loader. When a GTM container is configured in the banner, this module publishes named events with `ecommerce` payloads instead of loading a second Google tag; configure GA4 tags and consent checks in GTM as described in the banner's GTM guide. Google Signals and advertising-personalization configuration remain disabled in this GA4 module; consent signals do not automatically enable those product features.

Prefer the shared provider settings below for new external CMP integrations. Without an authoritative or expected CMP, the following legacy compatibility API remains available. The standalone adapter remains Basic-only; it requires an explicit grant and never manufactures consent.

```javascript
// Before the module loads: provide the visitor's actual CMP decision.
window.jooboxGa4Consent = {
  analytics_storage: 'granted',
  ad_storage: 'denied',
  ad_user_data: 'denied',
  ad_personalization: 'denied'
};

// After the module loads: apply subsequent consent changes.
if (window.jooboxGa4) {
  window.jooboxGa4.setConsent(window.jooboxGa4Consent);
}
```

The example assumes the visitor has already granted analytics consent. Use `denied` when consent is absent or withdrawn; never grant consent merely because the module is enabled. Updates can also be dispatched as a `joobox:consent` custom event whose `detail` contains the same consent object.

In Basic mode, the module does not load the Google tag or request AJAX cart snapshots before analytics consent. Advanced mode changes Google tag loading only when explicitly enabled in the Joobox banner; cart snapshots still require consent. After withdrawal, it blocks its own measurement events and updates Google consent settings. A Google tag already loaded cannot be unloaded, and the consent update may send a consent ping.

## Ecommerce events

| Event | Automatic trigger |
| --- | --- |
| `page_view` | First analytics consent on the rendered page |
| `view_item` | Initial product-page render |
| `view_cart` | Cart-page render |
| `begin_checkout` | Checkout-page render |
| `add_to_cart` | Positive quantity delta after `updateCart` or `updatedCart` |
| `remove_from_cart` | Negative quantity delta after `updateCart` or `updatedCart` |
| `purchase` | Authorized order-confirmation render |

Cart tracking compares confirmed cart states, rather than button clicks or the AJAX response's resulting line quantity. For example, 1 → 2 sends quantity 1. Full `resp.cart.products` snapshots preserve rapid successive changes; duplicate notifications with the same quantities produce no additional event. Product, combination and numeric customization identifiers form the line identity. Failed mutations are ignored. Missing tax-exclusive prices are resolved through the private current-cart endpoint, never inferred from formatted tax-inclusive prices. Cart event values are rounded to six decimal places, consistent with the existing payload mapper.

Themes providing only refresh notifications use a serialized current-cart fetch. Such notifications cannot reconstruct intermediate mutations or arbitrary response ordering without full snapshots/server revisions. An unavailable price suppresses the affected event rather than inventing a value. After consent restoration, initialization establishes a baseline without replaying previously denied mutations. Cart state remains in memory, without new persistent browser storage.

`scroll` is supplied by GA4 Enhanced Measurement when enabled; `user_engagement` is collected automatically by Google. This module adds neither event manually and preserves `send_page_view: false` together with its explicit page view. Check your GA4/GTM configuration for additional page-view or ecommerce publishers. See [Google's event documentation](https://developers.google.com/analytics/devguides/collection/ga4/events).

The merchant previously confirmed `page_view`, `view_item`, `view_cart`, `purchase`, `remove_from_cart`, `scroll` and `user_engagement` in DebugView. The 1.01.01 cart fix is locally regression-tested; corrected `add_to_cart` still requires merchant DebugView acceptance after installation.

Prices use PrestaShop's current pricing context. Cart events use the visitor's currency and product prices after product-level reductions, excluding tax; separate cart-rule coupons are not allocated to these events. Purchase events use the order's stored currency and totals, with product revenue excluding tax, shipping and wrapping. Order-level adjustments are allocated proportionally to purchase item prices; the tax field contains the order's total tax.

**A purchase event represents order confirmation, not confirmed payment settlement.** Visitors who do not return from a payment gateway may not produce a purchase event. Local deduplication does not guarantee exactly-once delivery across tabs or devices, or when requests are blocked. Events include at most 200 items; their value can still represent the full cart or order.

The following events require an adapter for your theme, checkout or wishlist module: `view_item_list`, `select_item`, `add_shipping_info`, `add_payment_info` and `add_to_wishlist`. Product variants changed through AJAX also require theme integration for additional product-view events.

```javascript
if (window.jooboxGa4) {
  window.jooboxGa4.event('add_shipping_info', {
    currency: 'EUR',
    value: 25,
    shipping_tier: 'Standard',
    items: [{item_id: '7', item_variant: '12', price: 25, quantity: 1}]
  });
}
```

Send these events after the relevant action succeeds, using real tax-exclusive prices and the corresponding currency. The module does not implement refunds, server-side Measurement Protocol, a local analytics dashboard or migration of statistics from `jooim_analytics`.

## Privacy

By default the module sends no customer identifiers. Optional User-ID uses an opaque, shop-scoped HMAC for signed-in non-guest customers. Optional enhanced purchase conversions send only a normalized SHA-256 email hash for a purchase owned by the current customer session and shop. Both features require analytics_storage and ad_user_data grants, remain disabled by default and respect DNT/GPC. Email hashes and User-ID remain pseudonymous personal data. No raw email, names, phone numbers or addresses are sent by these features. Page and referrer query strings/fragments are removed, and custom ecommerce fields remain allowlisted. No identifier is stored in sessionStorage by this module; ordinary purchase deduplication continues to use sessionStorage after consent.

Google Analytics may create cookies and process visitor data after consent. URL paths, product names and custom integrations must also be kept free of personal data. Site-wide privacy compliance depends on the consent manager, Google stream settings and the store's complete configuration.

## Consent sources and interoperability

Choose the same **Consent source** in every participating module for each shop:

| Source | Setup and authority |
| --- | --- |
| Automatic | Existing native Joobox consent takes priority. Without an expected native banner, an unambiguous Cookiebot instance can be detected. |
| Joobox Cookie Banner | Requires the banner's public API; a missing API keeps optional tracking blocked. |
| Cookiebot | Install and configure Cookiebot separately. Only `hasResponse === true`, `consent.method === 'explicit'` and actual boolean category decisions are mapped. Cookiebot owns Google consent commands. |
| Custom CMP adapter | Connect your CMP's verified decisions using the example below. GA4 owns Basic Google signals; no second banner is displayed. |

The shared interface keeps `JooboxConsent.version === '2.0'` and adds `protocolVersion === '2.1'`. `getState(category)` returns `granted`, `denied` or `unknown`; `allowed(category)` is true only for a grant. Analytics and marketing are independent. Missing categories, unknown sources and conflicting source/shop configurations never grant tracking. Use the matching audit implementation in all modules when using these new provider settings; older release tags may not contain them.

For a custom CMP, configure **Custom CMP adapter** and publish its actual current state after the provider script is available, on restoration and on every change:

```js
// Example only: these states must come from the visitor's actual CMP decision.
window.JooboxConsentProvider.publish('custom', '1', {
  analytics: 'granted',
  marketing: 'denied',
  preferences: 'denied',
  ad_user_data: 'denied',
  ad_personalization: 'denied'
});
```

Replace `1` with the current shop ID. Handle `joobox:provider-open` and `joobox:provider-withdraw` by opening or withdrawing through the real CMP. External CMPs own persistence, cleanup and their consent UI. A native Joobox banner configured for an external provider delegates footer actions and hides its own choice dialog.

External integrations can read `window.JooboxConsent.getState('analytics')`, register lifecycle callbacks with `register(category, start, stop)`, or use `subscribe(callback, {id: 'your-integration'})`; subscriptions immediately receive the restored state and return an unsubscribe function. Repeated IDs retain one subscriber. `diagnostics()` identifies source/shop/conflicts without verifying vendor delivery. Google commands, `gtag` presence or `__tcfapi` presence alone never authorize Meta or Heureka. TCF requires a custom adapter that checks both applicable purposes and the particular vendor's authorization; automatic TCF/GPP adapters are not supplied.

## Staging checks and troubleshooting

1. Test a fresh visitor, stored acceptance, stored refusal, analytics-only, marketing-only and both categories. Check requests and storage in browser developer tools; a configured ID alone is not proof of delivery.
2. Grant consent after page load, then withdraw during a pending request. Confirm future events stop. Already transmitted events cannot be recalled; external SDK-owned retries may continue.
3. Repeat initialization and consent notifications. Review the documented per-page deduplication limits and repeat order confirmation in another tab.
4. Test two shops with different IDs, languages, currencies and tax rules. Confirm each shop uses its own saved settings and authority.
5. If tracking stays blocked, inspect `window.JooboxConsent.diagnostics()`, source selection, privacy signals, CSP, ad blockers and required theme hooks. Never force a grant to make a test pass.
6. Review Back Office duplicate-module warnings and manually inspect theme/GTM tags. Detection covers known enabled module names; it cannot discover every third-party installation or safely disable one.

Back Office diagnostics describe saved configuration. They cannot read arbitrary visitors' decisions or verify remote acceptance. Keep early consent scripts in their documented order; do not combine/defer them through theme optimizers without checking the result.

## Languages

English, French, German, Polish, Czech, Slovak, Spanish, Italian, Portuguese, Dutch, Luxembourgish, Danish, Swedish, Norwegian, Finnish, Ukrainian, Bulgarian, Croatian, Estonian, Greek, Hungarian, Irish, Latvian, Lithuanian, Maltese, Romanian and Slovenian are bundled.

Regional catalogues cover French, Dutch and German for Belgium; English and French for Canada; and French, German and Luxembourgish for Luxembourg. Norwegian `nb` and Irish English `en-ie` aliases are also included.

Administration text follows the employee's language; storefront attribution follows the visitor's language. English is the fallback. Bundled JSON catalogs provide deterministic fallback; native XLIFF catalogs expose supported texts in PrestaShop’s module translation editor. Native-speaker review is recommended.

## Support

This free GitHub module is provided without individual technical support. Installation, configuration, production testing, updates and troubleshooting are available to customers of Joobox PrestaShop Cloud or another paid service expressly agreed with JOO INTERNET MEDIA LTD.

[Get Joobox support](https://support.joobox.eu) · [GitHub repository](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_ga4_v2)

The update panel manually checks the latest published stable GitHub release, with a six-hour cache between checks for each shop. A release must contain the expected installation ZIP and SHA-256 assets. Failed or unknown checks do not imply that the module is up to date. Check timestamps are displayed in UTC; updates are never installed automatically.

## Development and distribution

Run the isolated PHP regression checks:

```sh
php tests/run.php
```

On macOS, run the frontend contract checks using JavaScriptCore:

```sh
osascript -l JavaScript tests/front.jxa.js "$PWD/views/js/front.js"
```

Build an installation archive with Python 3:

```sh
python3 tools/build.py --candidate
```

The build creates:

```text
dist/audit-candidate/jooim_ga4_v2-v1.01.01.zip
dist/audit-candidate/jooim_ga4_v2-v1.01.01.zip.sha256
```

Verify the checksum from the distribution directory:

```sh
cd dist/audit-candidate
shasum -a 256 -c jooim_ga4_v2-v1.01.01.zip.sha256
```

Full project documentation is maintained locally in `docs/`. The `docs/` and `dist/` directories are ignored by Git. Installation archives exclude documentation, Git metadata, tests and build tools.

### Validation status

Local regression checks use PrestaShop API doubles and browser fixtures. They cover consent, validation, shop isolation and tracking lifecycles; they do not certify real PrestaShop compatibility. Module runtime syntax targets PHP 7.4+, while each PrestaShop release imposes its own PHP requirements. Automated execution in this audit uses PHP 8.4 and macOS JavaScriptCore; PHP 7.4/8.1 execution remains unverified.

**Real PrestaShop 8/9 installation, upgrades, multishop checkout, themes, CSP/optimizers and vendor dashboard/network acceptance remain staging release gates.** New technical labels may fall back to English; native-speaker review of translations remains necessary. Packages under `dist/audit-candidate/` are review builds using unchanged source versions, not newly approved releases.

PHPStan was not run: this repository has no installed analysis environment or platform stubs.

## Official references

- [PrestaShop multistore development](https://devdocs.prestashop-project.org/9/modules/concepts/multistore/)
- [PrestaShop JavaScript events](https://devdocs.prestashop-project.org/9/themes/reference/javascript-events/)
- [PrestaShop order-confirmation hook](https://devdocs.prestashop-project.org/9/modules/concepts/hooks/list-of-hooks/displayorderconfirmation/)
- [Google Analytics 4 ecommerce measurement](https://developers.google.com/analytics/devguides/collection/ga4/ecommerce)
- [Google Consent Mode implementation](https://developers.google.com/tag-platform/security/guides/consent)

## License and required attribution

This version is distributed under **[Joobox Module License 1.0](LICENSE)**, a custom MIT-derived license. **It is not the standard MIT License.** Earlier copies distributed under MIT retain their original license terms.

Each online store using this module, including modified versions and every shop in a multishop installation, must retain a visible, readable and clickable footer link with the anchor text **joobox.eu** pointing to **https://joobox.eu/**. Distributors must preserve the attribution condition and functionality. See the license for the full terms.


## Localization

English is the source language. Bundled JSON dictionaries provide deterministic locale → language → English fallback; native PrestaShop XLIFF dictionaries and literal extraction manifests expose the same wordings under `International > Translations > Installed modules translations`. Installed languages are required for the native editor. Existing classic dictionaries remain available where present. Belgian locales use Dutch, French or German; Canadian locales use English or French. Norwegian Bokmål, Luxembourgish and Icelandic catalogs are included. These regional names do not imply separate languages.

Catalog presence and structural validation do not certify translation quality. Some diagnostic and legacy wordings still fall back to English. Run `python3 tools/check-translations.py` for exact per-locale unchanged-English inventories in the ignored local `docs/appearance-localization/` directory. Native speaker review and installation-level native editor checks remain required.


## Cart endpoint troubleshooting

The read-only `/module/jooim_ga4_v2/cart` route returns a JSON snapshot of the current visitor’s current-shop cart. It is always dispatched as AJAX after native controller construction, even for an older cached client without a JSON Accept header. It does not render theme content/header/footer. Current clients explicitly request `application/json`. Cross-origin requests and disabled tracking remain rejected; no supplied cart/shop ID selects another visitor’s cart.

If a previous installation returns HTTP 500, update the module files, clear PrestaShop/Smarty and external caches, then check the cart request in browser developer tools after analytics consent. The expected response is HTTP 200 with JSON. A separate bot-protection HTML response is not JSON; a persistent failure requires the matching PHP error-log entry. No live production fix is implied by local regression tests.

Settings use three functional, localized tabs: Measurement, Orders and Advanced. There is no appearance tab. Diagnostics display the translated configured provider name. Automatic refunds, historic order backfill and conversion-value switches remain outside this implementation. Purchase values remain tax/shipping/wrapping-exclusive after discounts.

## Additional ecommerce settings

| Tab / option | Default | Behavior |
| --- | --- | --- |
| Measurement / Product categories | No categories | Optionally send the current shop/language’s default product category or root-to-leaf hierarchy, up to item_category5. Home/root categories are excluded from the hierarchy. Historical orders use the current product taxonomy; deleted products cannot be reconstructed. |
| Orders / Order identifier | Order ID | Preserve existing shop-ID + order-ID. Reference mode sends shop-ID + reference + internal order-ID because multiple native orders can share one reference. Changing modes may bypass previously recorded deduplication identities. |
| Orders / Send orders from ID | 0 | Inclusive lower bound on internal order ID for future confirmation events; zero imposes no limit. This does not import historical orders or confirm payment settlement. |
| Advanced / User-ID | Off | An authenticated, non-guest customer receives a shop-scoped opaque identifier through the private endpoint after both required consents. It is a Google configuration value, not a user property or custom event field. |
| Advanced / Enhanced conversions for purchases | Off | On an eligible purchase only, send sha256_email_address under user_data. Guests qualify only with a live guest session owning that order; possession of an order URL alone does not expose an email hash. |

Before enabling enhanced conversions, enable **User-provided data collection** and the corresponding Google tag capabilities in the correct GA4 property, review Google’s terms, update your privacy/CMP disclosures, and validate the setup. Enabling this module option cannot configure or certify the Google account. Automatic scraping of form fields is not implemented. Google Ads enhanced conversions are a separate setup.

For direct tagging, User-ID is configured for the selected Measurement ID and the hash is scoped to the purchase event. For GTM, map the data-layer `user_id` into the Google tag configuration. Fire/update that Google tag on the module’s `jooim_ga4_identity` custom event with automatic page views disabled, so the configuration is updated before following measurement events. Map purchase-event `user_data` into the GA4 purchase event tag. Use the module’s event triggers; avoid duplicate automatic purchase tags. Hash data is cleared from the data-layer model immediately after the purchase event. No direct Google loader is added in GTM mode. Test your actual container configuration.

The private identity endpoint uses the current first-party customer session and shop; it never accepts a customer ID from the caller. It requires same-origin/custom consent-intent headers, refuses DNT/GPC and sends private/no-store responses. These browser headers are not a signed consent receipt and must not be treated as authorization for a server-side tracking job. The browser’s authoritative CMP state gates both requests and measurement. Identifier responses arriving after withdrawal are ignored and pending requests are aborted. Identifier failure/timeouts do not prevent anonymous ecommerce measurement.

Normal login/logout navigation starts a new page with cleared identifier configuration. BFCache restoration refreshes identifiers. Custom AJAX login/logout implementations must call `window.jooboxGa4.refreshIdentity()` or dispatch `joobox:ga4-identity-refresh` after the session change; this prevents stale account identity in an existing document. Initial page/purchase events wait for the optional identifier request (bounded to eight seconds in browsers with AbortController). An identifier grant after an already emitted purchase does not resend that purchase.

All settings are stored for the selected shop. A random User-ID signing salt is created only by an authorized settings save when User-ID is first enabled; never publish configuration/database backups containing that salt. No customer-specific fields or hashes are embedded in cacheable storefront HTML. No database migration, queue or external dependency is added.

Official implementation references: [GA4 User-ID](https://developers.google.com/analytics/devguides/collection/ga4/user-id), [user-provided data with gtag.js](https://support.google.com/analytics/answer/14171598?hl=en) and [GA4 ecommerce](https://developers.google.com/analytics/devguides/collection/ga4/ecommerce).

### Local cart regression test

On macOS with JavaScriptCore:

```sh
/System/Library/Frameworks/JavaScriptCore.framework/Versions/A/Helpers/jsc tests/cart-events.js -- views/js/front.js
```

This uses native promises and synthetic event/fetch doubles, with no Google requests. `window.jooboxGa4.diagnostics()` exposes cart source counts, state transitions, duplicate/stale suppression and failures, without cart contents or customer identifiers. `remoteAcceptance` remains `not-verified`; counters do not prove Google receipt.

## Multilingual user documentation and Back Office Manual

The language selector links to 28 equivalent user guides in root-level `README.<language>.md` files. English remains `README.md`. Regional French/Dutch/German Belgian variants and English/French Canadian variants use their canonical language guides. Norwegian `no`/`nn` use the Bokmål guide; a separate Nynorsk translation is not supplied. Icelandic and Luxembourgish guides are included. The original extended English technical reference is retained here for developer and detailed integration information.

Open the module configuration and choose **Manual** below the module icon/title. The tab caption and its 15 user-guide sections follow the Back Office language, with regional-language and English fallback. It is read-only, works without external requests and shares its source paragraphs with the localized README. Existing configuration permissions, save forms and frontend consent/measurement behavior remain unchanged. The Heureka settings panel now has Settings and Manual tabs; GA4 keeps Measurement, Orders and Advanced plus Manual; the banner appends Manual to its existing tabs.

Documentation maintenance:

```sh
python3 tools/readme/make.py
python3 tools/readme/make.py --check
python3 tools/readme/check.py
php tools/readme/test.php
```

Edit `tools/readme/locales.json`, update every affected language, regenerate README/Manual files and update the internal project records with every functional change. Commit the public user guides, source messages, renderer and runtime Manual JSON together. `check.py` checks required sections/locales, navigation and local links, technical tokens, API spellings, versions, encoding and exact generated content. Identical untranslated English paragraphs are errors; this cannot certify semantic translation quality. Native-speaker review is not claimed. Internal reports remain in ignored `docs/`; they are not runtime documentation.

Installation archives include localized user README files so their language links work after extraction, as well as the local Manual content. They exclude the documentation generator, tests, internal reports and AGENTS.md. Local candidates are not published releases.

## Consent recovery and checkout patch — 1.01.01

Unknown consent blocks Basic Google loading and optional requests. An explicit denial discards pending confirmation events. Withdrawal aborts optional identity/cart/checkout requests and invalidates their results. Regrant starts a new asynchronous chain even when an older transport ignores abort; it reuses the loaded Google tag and reconfigures its destination with `send_page_view:false`. Repeated notifications do not repeat the page view or a recorded purchase. Events attempted while denied are discarded. Already handed-off Google requests cannot be recalled.

Native `order` checkout and `OrderControllerCore` overrides are recognized independently of a renamed `php_self`; a cart page alone produces only `view_cart`. Empty or foreign-shop carts do not produce checkout events. Standard AJAX checkout steps on the same page do not repeat `begin_checkout`. Themes must render `displayFooter` to load this module. No universal third-party checkout detection is claimed.

An external/one-page checkout adapter must call the following **after its checkout application confirms entry**, not on a checkout-link click or cart view:

```js
window.jooboxGa4.beginCheckout();
```

The method reads the current same-origin, shop-scoped cart endpoint after analytics consent, uses tax-exclusive item prices, recomputes `value = sum(price * quantity)`, excludes shipping/tax and emits once per page. It returns whether a request was started, not Google acceptance. It retries only on a later explicit adapter call after failure; withdrawal cancels pending work. Customer fields are never accepted from the adapter. The existing `event()` interface remains available; its `begin_checkout` events share the same deduplication guard.

The automated suites use synthetic provider/PrestaShop doubles; they do not demonstrate production `g/collect` delivery or DebugView acceptance. A read-only public request to the merchant site returned HTTP 401 Bot check on 2026-11-04. The actual checkout module and cause of the reported production symptoms remain unconfirmed without a sanitized HAR and staging validation.

Upgrade without uninstalling: back up both module directories/configuration, test on staging, install the matching Cookie Banner 1.02.01 and GA4 1.01.01 installation ZIPs through Module Manager, clear PrestaShop/CCC/browser asset caches, then follow the consent/checkout test sequence. No settings or database migration is required. Roll back both directories to their saved versions and clear caches; do not remove consent records or change transaction IDs.

In Basic mode, the module-owned `ga-disable-<Measurement ID>` flag also stops the already-loaded Google destination during withdrawal; actual regrant releases that flag. A pre-existing external opt-out stays respected (`externalOptOut` diagnostic), and cannot be bypassed by accepting this banner. Advanced preloading requires an enabled Google signal owner. See [Google privacy controls](https://developers.google.com/tag-platform/security/guides/privacy).
