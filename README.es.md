# Seguimiento de comercio electrónico

Mida los eventos de la tienda y las compras con Google Analytics 4 según el consentimiento analítico.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_ga4_v2` · `1.01.02`

Guía de usuario compartida por variantes regionales; sin revisión de hablante nativo. La referencia técnica inglesa contiene detalles adicionales para desarrolladores.

<!-- user-guide:overview -->
## Descripción

Medición GA4 de visitas y comercio electrónico según consentimiento.

<!-- user-guide:features -->
## Funciones principales

page_view, view_item inicial, view_cart, begin_checkout, diferencias de cantidad y purchase autorizado automáticos. Listas, selección, envío/pago requieren adaptadores; refund no implementado.

<!-- user-guide:requirements -->
## Requisitos

Requiere administrador, tienda funcional, JavaScript y hooks del tema. Configure cada tienda por separado.

<!-- user-guide:platforms -->
## Versiones compatibles

Objetivo: PrestaShop 8.x/9.x. Sintaxis compatible con PHP 7.4; utilice el PHP exigido por su versión de PrestaShop y pruebe la instalación.

<!-- user-guide:installation -->
## Instalación

Haga copia y pruebe en preproducción. Descargue ZIP de instalación y SHA256 de los adjuntos de GitHub, compruebe la suma e importe con el gestor de módulos. No instale el Source code ZIP automático.

<!-- user-guide:configuration -->
## Configuración

Introduzca GA4 Measurement ID G-…, fuente correspondiente y Debug opcional. Pedidos: identificador de transacción/ID mínimo. Avanzado: categorías, User-ID y compras mejoradas opcionales; configure Google/GTM por separado.

<!-- user-guide:consent -->
## Integración del consentimiento

Selección automática: JOObox nativo o Cookiebot inequívoco. Basic bloquea analítica desconocida/rechazada; Advanced explícito es excepción Google limitada. Permisos publicitarios independientes; retirar bloquea futuros eventos no autorizados.

<!-- user-guide:usage -->
## Uso

Use GA4 DebugView y diagnóstico. Carrito1→2 envía quantity 1; notificaciones dobles sin duplicados. Valores sin impuestos; purchase tras descuentos sin envío/embalaje. scroll/user_engagement siguen automáticos de Google. La corrección espera aceptación del comerciante en DebugView.

<!-- user-guide:verification -->
## Pruebas y verificación

Pruebe consentimiento desconocido, rechazado, concedido, restaurado y retirado; red, almacenamiento, importes y separación de tiendas. El diagnóstico no demuestra recepción del proveedor.

<!-- user-guide:troubleshooting -->
## Solución de problemas

Revise tienda, fuente de consentimiento, ajustes, hooks, CSP, bloqueadores y caché. No fuerce consentimiento ni divulgue claves/datos de clientes.

<!-- user-guide:limitations -->
## Compatibilidad y límites

Sin certificación jurídica o universal de plataforma. Pruebe tema, pago, optimizadores, navegadores y multitienda. Los datos enviados no se pueden recuperar; la limpieza del SDK depende del proveedor.

<!-- user-guide:faq -->
## Preguntas frecuentes

¿Sin medición? Compruebe primero el consentimiento analítico real. El módulo no configura cuentas Google/Heureka ni bloquea automáticamente scripts ajenos.

<!-- user-guide:updates -->
## Actualizaciones

Haga copia, pruebe el ZIP aprobado y repita la aceptación. La comprobación de versiones no instala actualizaciones automáticamente.

<!-- user-guide:license -->
## Licencia

Licencia propia derivada de MIT, no MIT estándar. Mantenga el enlace joobox.eu visible y pulsable en el pie de cada tienda; los módulos comparten un enlace.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Autor y asistencia

Este módulo GitHub gratuito no incluye asistencia técnica individual. Instalación, configuración, pruebas productivas, actualizaciones y resolución de problemas son servicios de pago Joobox PrestaShop Cloud o acordados con JOO INTERNET MEDIA LTD.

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
