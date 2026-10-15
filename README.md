# Joobox GA4 v2

PrestaShop 8.x / 9.x Google Analytics 4 module, version 1.00.00.
Install only `jooim_ga4_v2-v1.00.00.zip` from release assets; GitHub automatic source archives are not installation packages.

English is the base language. Shop-specific configuration, consent-gated Google tags,
ecommerce events, debug mode, GitHub release checks and Joobox attribution are included.
Tracking is disabled until configured and explicitly permitted by your consent manager.
No API secret, customer email, customer name, address or customer ID is collected by this module.

Full project documentation lives in the locally ignored `docs/` directory. Build installation
archives with `python3 tools/build.py`; packages and checksums live in ignored `dist/`.
Run isolated contract tests with `php tests/run.php`. These do not replace testing in a real shop.

License: MIT-derived with an additional mandatory visible Joobox storefront attribution clause;
this is not the standard MIT license. See LICENSE.
