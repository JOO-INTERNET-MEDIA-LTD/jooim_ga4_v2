# Changelog

## 1.01.01 — 2026-11-04 (local candidate)

Reset abandoned asynchronous consent epochs; re-arm existing Google destination without duplicate page views or purchase replay. Recognize core checkout overrides and provide an explicit consent-gated `beginCheckout()` adapter with current-cart financial validation. Add lifecycle/checkout regression tests.

The module-owned Google collection guard now follows Basic consent and regrant; pre-existing external opt-outs remain authoritative. Native Google decisions synchronize the guard before consent commands. Explicit legacy rejection also discards pending confirmation events.
