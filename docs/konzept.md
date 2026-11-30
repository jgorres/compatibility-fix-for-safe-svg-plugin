# Compatibility Fix for Safe SVG – Konzept und Aufbau

Version: 1.2 · Stand: 30.11.2026 · Plugin-Version: 1.2.0

## 1. Zweck

Das Plugin behebt einen Konflikt zwischen „Safe SVG" (10up) und „Enable
Media Replace": Ohne es lassen sich vorhandene Medien nicht durch SVG-Dateien
ersetzen. Es registriert die nötigen MIME-Filter global, aber nur, wenn
Safe SVG aktiv ist, damit kein ungeprüfter SVG-Upload möglich wird. Eine
einzige Datei, keine eigenen Strings, keine Optionen. Seit 1.0.0 im
WordPress-Verzeichnis (`https://wordpress.org/plugins/compatibility-fix-for-safe-svg/`).

## 2. Verzeichnisse

Das Projekt liegt unter
`~/dev/jgorres-im-WP-Repository/compatibility-fix-for-safe-svg/` nach dem
Schema der `README.md` in `~/dev/jgorres-im-WP-Repository/`. Das Git-Repo
entstand am 03.10.2026 aus dem SVN-trunk; ältere Stände gibt es nur als
SVN-Tags.

```
compatibility-fix-for-safe-svg/
├── plugin/                    ausgeliefertes Plugin
│   ├── compatibility-fix-for-safe-svg.php   Header, Filter, Bewertungshinweis, Aktivierungshook
│   ├── readme.txt             für das WordPress-Verzeichnis
│   ├── uninstall.php          löscht die Daten des Bewertungshinweises je Site
│   ├── includes/              class-compatibility-fix-for-safe-svg-review-notice.php
│   │                          (erzeugte Kopie, Abschnitt 6), index.php
│   └── languages/             compatibility-fix-for-safe-svg.pot (seit 1.2.0), index.php
├── assets/                    WP.org-Assets: icon.svg, icon-128x128, icon-256x256,
│                              banner-772x250, banner-1544x500
├── docs/                      diese Doku
├── glotpress/                 .po-Stände von translate.wordpress.org: Header (du)
│                              und Readme (du und Sie)
├── svn/                       SVN-Checkout trunk/, tags/1.1.1, tags/1.1.2, assets/ (nicht im Git)
├── dist/                      Release-ZIPs (nicht im Git)
├── build.sh                   prüft Header und Stable tag, schreibt dist/<slug>-<version>.zip
├── .distignore, LICENSE, composer.json, phpcs.xml.dist, phpstan.neon.dist,
│   phpstan-bootstrap.php, stubs/
```

Git-Remote `origin`: `https://github.com/jgorres/compatibility-fix-for-safe-svg-plugin`
(öffentlich, Branch `main`; GitHub hat den Initial-Commit mit `LICENSE`
angelegt); diese Adresse steht als `Plugin URI` im Header. Push von Hand nach
jedem Commit.

Namensregeln: Slug und Text-Domain `compatibility-fix-for-safe-svg`,
Funktionen `compatibility_fix_for_safe_svg_` (seit 1.0.0, bleibt wegen der
veröffentlichten Hook-Namen; kein `jgor_`-Prefix).

## 3. Werkzeuge

```bash
composer install       # einmalig
composer check         # PHPCS (WPCS, PHP 7.4+) und PHPStan Level 6
./build.sh             # Release-ZIP nach dist/
```

Plugin Check auf dem entpackten ZIP:
`wp plugin check <entpackt> --path=/var/www/local-sites/plugintest.local`.

## 4. Release

1. Version in Header und `readme.txt` (Stable tag, Changelog, Upgrade Notice); `.pot` neu
   erzeugen (`build.sh` prüft deren Version).
2. `composer check`, `./build.sh`, Plugin Check.
3. `plugin/` nach `svn/trunk/` spiegeln, `svn cp trunk tags/<version>`, `svn ci`.
4. Bei Readme-Änderungen die `.po` in `glotpress/` nachziehen und über
   translate.wordpress.org einreichen (Skill `glotpress-de`).

## 5. Entschiedene Fragen

| Frage | Entscheidung | Grund |
| --- | --- | --- |
| Übersetzungen | nur über translate.wordpress.org | im Paket liegt seit 1.2.0 nur die `.pot` mit den sieben Strings des Bewertungshinweises; Header und Readme übersetzt GlotPress |
| `Tested up to` | nur in `readme.txt` | die Einreichung lehnt die Zeile im Header ab; aus dem trunk am 01.10.2026 entfernt, Release mit 1.1.3 |
| `Plugin URI` | GitHub-Repo | WordPress.org verlangt eine eigene Seite, keine WordPress.org-Adresse |
| Funktions-Prefix | `compatibility_fix_for_safe_svg_` | veröffentlicht seit 1.0.0, Umbenennung brächte nichts |

## 6. Bewertungshinweis (Review Notice)

Gemeinsames Modul aus `~/dev/jgorres-im-WP-Repository/_review-notice/` (Modul 1.1.0 seit
30.11.2026, vorher 1.0.0; Konzept dort). Es bittet Administratoren einmal um eine Bewertung im WordPress-Verzeichnis: drei Links
ohne JavaScript (bewerten, 30 Tage vertagen, nie wieder), Status je Benutzer, keine
Datenübertragung. Eingebaut mit Plugin 1.2.0. Damit bekommt das Plugin erstmals eigene
Strings, eigene Daten, einen Ordner `includes/`, eine `uninstall.php` und einen
Aktivierungshook.

- **Kopie:** `plugin/includes/class-compatibility-fix-for-safe-svg-review-notice.php`,
  erzeugt mit `install.sh ../compatibility-fix-for-safe-svg --fn-prefix
  compatibility_fix_for_safe_svg --class-prefix Compatibility_Fix_For_Safe_SVG`. Nicht von
  Hand ändern; bei einer neuen Modul-Version neu erzeugen (`install.sh --check`).
- **Hauptdatei:** Klassendatei mit `file_exists()` laden,
  `Compatibility_Fix_For_Safe_SVG_Review_Notice::init()`, neue Funktion
  `compatibility_fix_for_safe_svg_activate()` mit `register_activation_hook()`.
- **Bestehende Installationen:** Ein Update löst den Aktivierungshook nicht aus. Die Klasse
  setzt den Zeitstempel dann beim ersten Admin-Aufruf, die 14 Tage zählen ab dem Update.
- **Anzeige:** nur Dashboard und Plugin-Liste (keine eigene Seite), nur mit `manage_options`.
- **Bedingung „im Einsatz“:** `compatibility_fix_for_safe_svg_is_active()`. Ohne aktives
  Safe SVG registriert das Plugin nichts Wirksames, der Hinweis bleibt dann aus.
- **Daten:** Option `compatibility_fix_for_safe_svg_review_notice_installed` (Zeitstempel je
  Site, ohne Autoload) und User-Meta `compatibility_fix_for_safe_svg_review_notice`.
- **Deinstallation:** neue `uninstall.php`, ruft `uninstall()` je Site auf.
- **Filter:** `compatibility_fix_for_safe_svg_review_notice_enabled`, `_days`,
  `_snooze_days`, `_screens`.
- **Strings:** sieben in der neuen `.pot`; Übersetzung nach dem Release über
  translate.wordpress.org (wortgleich mit den anderen Plugins).
- **Geprüft am 27.11.2026:** `composer check` ohne Befund, `./build.sh` schreibt
  `dist/compatibility-fix-for-safe-svg-1.2.0.zip`, dieses ZIP auf `wp72-test.local`
  eingespielt, Funktionstest `tests/test-notice.js` ohne Fehler; Gegenprobe mit deaktiviertem
  Safe SVG: kein Hinweis.
- **Offen:** Plugin Check, SVN-Release 1.2.0 (führt Jörn aus), danach die sieben Strings in
  GlotPress (de/default, de/formal).

## Änderungen

| Version | Datum | Änderung |
| --- | --- | --- |
| 1.0 | 03.10.2026 | Erste Fassung: Git-Repo aus dem SVN-trunk im Ordnerschema, Plugin 1.1.3 (`Plugin URI`, Header ohne `Tested up to`), Prüfwerkzeuge, `build.sh` |
| 1.1 | 27.11.2026 | Plugin 1.2.0: Bewertungshinweis (Review Notice 1.0.0) nur bei aktivem Safe SVG; neu `includes/`, `uninstall.php`, Aktivierungshook, erste `.pot`, `build.sh` prüft die `.pot`-Version; neuer Abschnitt 6, Abschnitte 2, 4 und 5 angepasst |
| 1.2 | 30.11.2026 | Bewertungshinweis: Kopie auf Modul 1.1.0 erneuert (Zeitstempel wird nur auf Dashboard und Plugin-Liste gelesen statt bei jedem Admin-Aufruf, User-Meta bei der Deinstallation einmal gelöscht); Kommentar im Aktivierungshook angepasst; Einbau am 30.11.2026 durchgesehen, ohne Befund; Plugin-Version bleibt 1.2.0, weil unveröffentlicht (WordPress.org: 1.1.2) |
