# Suivi du commerce électronique

Mesurez les événements et les achats en magasin avec Google Analytics 4 en fonction du consentement analytique.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_ga4_v2` · `1.01.02`

Guide utilisateur. Les variantes régionales partagent cette traduction; aucune révision par un locuteur natif. La référence technique anglaise fournit les détails supplémentaires destinés aux développeurs.

<!-- user-guide:overview -->
## Présentation

Mesure GA4 des visites et du commerce électronique selon le consentement.

<!-- user-guide:features -->
## Fonctionnalités

page_view, view_item initial, view_cart, begin_checkout, écarts de quantité et purchase autorisé automatiques. Listes, sélection, livraison/paiement nécessitent des adaptateurs; refund absent.

<!-- user-guide:requirements -->
## Prérequis

Accès administrateur, boutique opérationnelle, JavaScript et hooks du thème requis. Configurez chaque boutique séparément.

<!-- user-guide:platforms -->
## Versions prises en charge

Cible: PrestaShop 8.x/9.x. Syntaxe compatible PHP 7.4; respectez la version PHP exigée par votre PrestaShop et testez l’installation.

<!-- user-guide:installation -->
## Installation

Sauvegardez et testez en préproduction. Téléchargez le ZIP d’installation et SHA256 des pièces jointes GitHub, vérifiez la somme et importez via le gestionnaire de modules. N’utilisez pas le Source code ZIP automatique.

<!-- user-guide:configuration -->
## Configuration

Saisissez GA4 Measurement ID G-…, la source correspondante et éventuellement Debug. Commandes: identifiant de transaction/ID minimal. Avancé: catégories, User-ID et achats enrichis facultatifs; configurez Google/GTM séparément.

<!-- user-guide:consent -->
## Intégration du consentement

Sélection automatique: JOObox natif ou Cookiebot non ambigu. Basic bloque l’analyse inconnue/refusée; Advanced explicite est une exception Google limitée. Les consentements publicitaires sont indépendants; le retrait bloque les futurs événements non autorisés.

<!-- user-guide:usage -->
## Utilisation

Utilisez GA4 DebugView et le diagnostic. Panier1→2 envoie quantity 1; pas de doublons entre notifications. Valeurs hors taxes; purchase après remises sans livraison/emballage. scroll/user_engagement restent automatiques Google. Le correctif panier attend la validation du marchand dans DebugView.

<!-- user-guide:verification -->
## Tests et vérification

Testez les consentements inconnu, refusé, accordé, restauré et retiré; vérifiez réseau, stockage, montants et séparation des boutiques. Le diagnostic ne prouve pas la réception du fournisseur.

<!-- user-guide:troubleshooting -->
## Dépannage

Vérifiez boutique, source du consentement, réglages, hooks, CSP, bloqueurs et cache. Ne forcez pas le consentement et ne partagez ni clés ni données clients.

<!-- user-guide:limitations -->
## Compatibilité et limites

Aucune certification juridique ou plateforme générale. Testez thème, paiement, optimisation, navigateurs et multiboutique. Les données envoyées ne peuvent être rappelées; le nettoyage du SDK dépend du fournisseur.

<!-- user-guide:faq -->
## Questions fréquentes

Aucune mesure? Vérifiez d’abord le consentement analytique réel. Le module ne configure pas les comptes Google/Heureka et ne bloque pas automatiquement les scripts tiers.

<!-- user-guide:updates -->
## Mises à jour

Sauvegardez, testez le ZIP validé et répétez la recette. La vérification des versions n’installe pas automatiquement les mises à jour.

<!-- user-guide:license -->
## Licence

Licence personnalisée dérivée de MIT, pas la licence MIT standard. Conservez le lien joobox.eu visible et cliquable en pied de chaque boutique; les modules partagent un seul lien.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Auteur et assistance

Ce module GitHub gratuit ne comprend pas d’assistance technique individuelle. Installation, configuration, tests en production, mises à jour et dépannage relèvent des services payants Joobox PrestaShop Cloud ou convenus expressément avec JOO INTERNET MEDIA LTD.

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
