# Google Analytics 4 for PrestaShop

Measure storefront visits and ecommerce activity with shop-specific GA4 configuration and explicit analytics consent.

| | |
| --- | --- |
| Module | `jooim_ga4_v2` |
| Version | `1.01.00` |
| Target platforms | PrestaShop 8.x and 9.x |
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
- English base text and 37 complete language catalogues, including regional variants.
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

Without the Joobox banner, connect an external CMP using the API below. The standalone adapter remains Basic-only; it requires an explicit grant and never manufactures consent.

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

## Languages

English, French, German, Polish, Czech, Slovak, Spanish, Italian, Portuguese, Dutch, Luxembourgish, Danish, Swedish, Norwegian, Finnish, Ukrainian, Bulgarian, Croatian, Estonian, Greek, Hungarian, Irish, Latvian, Lithuanian, Maltese, Romanian and Slovenian are bundled.

Regional catalogues cover French, Dutch and German for Belgium; English and French for Canada; and French, German and Luxembourgish for Luxembourg. Norwegian `nb` and Irish English `en-ie` aliases are also included.

Administration text follows the employee's language; storefront attribution follows the visitor's language. English is the fallback. Catalogues are maintained in `translations/*.json`; editing them through PrestaShop's Translation Manager is not supported. Native-speaker review is recommended.

## Support

This free GitHub module is provided without individual technical support. Installation, configuration, production testing, updates and troubleshooting are available to customers of Joobox PrestaShop Cloud or another paid service expressly agreed with JOO INTERNET MEDIA LTD.

[Get Joobox support](https://joobox.eu/) · [GitHub repository](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_ga4_v2)

The update panel manually checks the latest published stable GitHub release, with a five-minute interval between checks for each shop. A release must contain the expected installation ZIP asset. Failed or unknown checks do not imply that the module is up to date. Check timestamps are displayed in UTC; updates are never installed automatically.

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
python3 tools/build.py
```

The build creates:

```text
dist/jooim_ga4_v2-v1.01.00.zip
dist/jooim_ga4_v2-v1.01.00.zip.sha256
```

Verify the checksum from the distribution directory:

```sh
cd dist
shasum -a 256 -c jooim_ga4_v2-v1.01.00.zip.sha256
```

Full project documentation is maintained locally in `docs/`. The `docs/` and `dist/` directories are ignored by Git. Installation archives exclude documentation, Git metadata, tests and build tools.

### Validation status

Version 1.01.00 passed 71 isolated PHP assertions, 16 JavaScriptCore assertions and PHP syntax checks for 15 files on PHP 8.4.23. XML parsing, archive integrity, reproducible packaging and SHA-256 checks also passed. Relevant APIs were compared with official PrestaShop and Google documentation. The tests use platform and browser doubles and do not establish full platform compatibility.

**Real PrestaShop 8/9 installation, multishop, theme, consent-manager and payment-flow testing, and GA4 DebugView validation remain pending.** PHPStan was not run because the required tooling and PrestaShop analysis environment were unavailable. Translations have not received native-speaker review.

## Official references

- [PrestaShop multistore development](https://devdocs.prestashop-project.org/9/modules/concepts/multistore/)
- [PrestaShop JavaScript events](https://devdocs.prestashop-project.org/9/themes/reference/javascript-events/)
- [PrestaShop order-confirmation hook](https://devdocs.prestashop-project.org/9/modules/concepts/hooks/list-of-hooks/displayorderconfirmation/)
- [Google Analytics 4 ecommerce measurement](https://developers.google.com/analytics/devguides/collection/ga4/ecommerce)
- [Google Consent Mode implementation](https://developers.google.com/tag-platform/security/guides/consent)

## License and required attribution

This version is distributed under **[Joobox Module License 1.0](LICENSE)**, a custom MIT-derived license. **It is not the standard MIT License.** Earlier copies distributed under MIT retain their original license terms.

Each online store using this module, including modified versions and every shop in a multishop installation, must retain a visible, readable and clickable footer link with the anchor text **joobox.eu** pointing to **https://joobox.eu/**. Distributors must preserve the attribution condition and functionality. See the license for the full terms.
