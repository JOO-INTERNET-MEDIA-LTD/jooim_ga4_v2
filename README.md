# Google Analytics 4 – Ecommerce Tracking

Measure storefront visits and ecommerce activity with shop-specific GA4 configuration and explicit analytics consent.

| | |
| --- | --- |
| Module | `jooim_ga4_v2` |
| Version | `1.01.00` |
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
- English base text and 37 language catalogues, including regional variants.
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

Settings include analytics enablement, the GA4 Measurement ID and debug mode. Configuration changes require module-edit permission and access to the selected shop. Group-wide and all-shop configuration are not supported.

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
| `add_to_cart` | Positive quantity change following the theme's `updatedCart` event |
| `remove_from_cart` | Negative quantity change following the theme's `updatedCart` event |
| `purchase` | Authorized order-confirmation render |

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

The module does not map customer names, email addresses, addresses or customer IDs into analytics events. It removes query strings and fragments from page and referrer URLs, uses a generic page title and restricts custom events to supported ecommerce fields. It does not create its own persistent visitor identifier or analytics tables.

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

Administration text follows the employee's language; storefront attribution follows the visitor's language. English is the fallback. Catalogues are maintained in `translations/*.json`; editing them through PrestaShop's Translation Manager is not supported. Native-speaker review is recommended.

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
dist/audit-candidate/jooim_ga4_v2-v1.01.00.zip
dist/audit-candidate/jooim_ga4_v2-v1.01.00.zip.sha256
```

Verify the checksum from the distribution directory:

```sh
cd dist/audit-candidate
shasum -a 256 -c jooim_ga4_v2-v1.01.00.zip.sha256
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


## Localization and appearance

English is the source language. Bundled JSON dictionaries provide deterministic locale → language → English fallback; native PrestaShop XLIFF dictionaries and literal extraction manifests expose the same wordings under `International > Translations > Installed modules translations`. Installed languages are required for the native editor. Existing classic dictionaries remain available where present. Belgian locales use Dutch, French or German; Canadian locales use English or French. Norwegian Bokmål, Luxembourgish and Icelandic catalogs are included. These regional names do not imply separate languages.

Catalog presence and structural validation do not certify translation quality. Some diagnostic and legacy wordings still fall back to English. Run `python3 tools/check-translations.py` for exact per-locale unchanged-English inventories in the ignored local `docs/appearance-localization/` directory. Native speaker review and installation-level native editor checks remain required.

The `Appearance & Colors` tab explains why this tracking module has no customer-facing banner or dialog to style. Its shared footer credit follows the storefront theme. Configure consent appearance in the active consent manager. No additional consent prompt or nonfunctional color settings are introduced.
