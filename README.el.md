# Παρακολούθηση ηλεκτρονικού εμπορίου

Μετρήστε συμβάντα και αγορές καταστήματος με το Google Analytics 4 με βάση τη συναίνεση των αναλυτικών στοιχείων.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_ga4_v2` · `1.01.02`

Κοινός οδηγός για περιφερειακές παραλλαγές· χωρίς έλεγχο από φυσικό ομιλητή. Πρόσθετες λεπτομέρειες προγραμματισμού στην αγγλική τεχνική αναφορά.

<!-- user-guide:overview -->
## Επισκόπηση

Μέτρηση επισκέψεων και ηλεκτρονικού εμπορίου GA4 βάσει συγκατάθεσης.

<!-- user-guide:features -->
## Κύριες λειτουργίες

Αυτόματα page_view, αρχικό view_item, view_cart, begin_checkout, διαφορές ποσοτήτων και εξουσιοδοτημένο purchase. Λίστες, επιλογή, αποστολή/πληρωμή χρειάζονται προσαρμογείς· refund απουσιάζει.

<!-- user-guide:requirements -->
## Απαιτήσεις

Απαιτούνται διαχειριστής, λειτουργικό κατάστημα, JavaScript και hooks θέματος. Ρυθμίστε κάθε κατάστημα χωριστά.

<!-- user-guide:platforms -->
## Υποστηριζόμενες εκδόσεις

Στόχος: PrestaShop 8.x/9.x. Σύνταξη συμβατή με PHP 7.4· χρησιμοποιήστε την PHP που απαιτεί το συγκεκριμένο PrestaShop και δοκιμάστε την εγκατάσταση.

<!-- user-guide:installation -->
## Εγκατάσταση

Δημιουργήστε αντίγραφο και δοκιμάστε εκτός παραγωγής. Κατεβάστε ZIP εγκατάστασης και SHA256 από συνημμένα GitHub, ελέγξτε το άθροισμα και ανεβάστε μέσω διαχείρισης πρόσθετων. Όχι το αυτόματο Source code ZIP.

<!-- user-guide:configuration -->
## Ρυθμίσεις

Εισαγάγετε GA4 Measurement ID G-…, σωστή πηγή και προαιρετικό Debug. Παραγγελίες: αναγνωριστικό συναλλαγής/ελάχιστο ID. Προχωρημένα: κατηγορίες, προαιρετικά User-ID/ενισχυμένες αγορές· Google/GTM χωριστά.

<!-- user-guide:consent -->
## Ενσωμάτωση συγκατάθεσης

Αυτόματο: εγγενές JOObox ή σαφές Cookiebot. Basic αποκλείει άγνωστη/απορριφθείσα ανάλυση· ρητό Advanced είναι περιορισμένη εξαίρεση Google. Διαφημιστικές συγκαταθέσεις ανεξάρτητες· ανάκληση αποκλείει μελλοντικά μη επιτρεπόμενα συμβάντα.

<!-- user-guide:usage -->
## Χρήση

Χρησιμοποιήστε GA4 DebugView και διαγνωστικά. Καλάθι1→2 στέλνει quantity 1· διπλές ειδοποιήσεις χωρίς διπλά συμβάντα. Ποσά χωρίς φόρο· purchase μετά εκπτώσεις χωρίς μεταφορικά/συσκευασία. scroll/user_engagement παραμένουν αυτόματα Google. Διόρθωση καλαθιού αναμένει αποδοχή στο DebugView.

<!-- user-guide:verification -->
## Δοκιμές και επαλήθευση

Δοκιμάστε άγνωστη, απορριφθείσα, δοθείσα, επαναφερθείσα και ανακληθείσα συγκατάθεση· δίκτυο, αποθήκευση, ποσά και απομόνωση καταστημάτων. Τα διαγνωστικά δεν αποδεικνύουν παραλαβή παρόχου.

<!-- user-guide:troubleshooting -->
## Αντιμετώπιση προβλημάτων

Ελέγξτε κατάστημα, πηγή συγκατάθεσης, ρυθμίσεις, hooks, CSP, αποκλεισμούς και κρυφή μνήμη. Μην επιβάλλετε συγκατάθεση ή κοινοποιείτε κλειδιά/στοιχεία πελατών.

<!-- user-guide:limitations -->
## Συμβατότητα και περιορισμοί

Χωρίς γενική νομική ή πλατφορμική πιστοποίηση. Δοκιμάστε θέμα, ολοκλήρωση αγοράς, βελτιστοποίηση, προγράμματα περιήγησης και πολλαπλά καταστήματα. Απεσταλμένα δεδομένα δεν ανακαλούνται· καθαρισμός SDK ανά πάροχο.

<!-- user-guide:faq -->
## Συχνές ερωτήσεις

Δεν μετρά; Ελέγξτε πρώτα την πραγματική αναλυτική συγκατάθεση. Το πρόσθετο δεν ρυθμίζει λογαριασμούς Google/Heureka ούτε αποκλείει αυτόματα ξένα σενάρια.

<!-- user-guide:updates -->
## Ενημερώσεις

Δημιουργήστε αντίγραφο, δοκιμάστε εγκεκριμένο ZIP και επαναλάβετε αποδοχή. Ο έλεγχος εκδόσεων δεν εγκαθιστά αυτόματα ενημερώσεις.

<!-- user-guide:license -->
## Άδεια

Ειδική άδεια βασισμένη σε MIT, όχι τυπική MIT. Κρατήστε ορατό ενεργό σύνδεσμο joobox.eu στο υποσέλιδο κάθε καταστήματος· τα πρόσθετα μοιράζονται έναν σύνδεσμο.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Συντάκτης και υποστήριξη

Το δωρεάν πρόσθετο GitHub δεν παρέχει ατομική τεχνική υποστήριξη. Εγκατάσταση, ρυθμίσεις, δοκιμές παραγωγής, ενημερώσεις και αντιμετώπιση προβλημάτων είναι πληρωμένες υπηρεσίες Joobox PrestaShop Cloud ή συμφωνούνται με JOO INTERNET MEDIA LTD.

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
