# Notes-Addon-Starter: Lesezeichen

Ein vollständiges Beispiel-Addon für [Notes](https://github.com/SEP777/notes) – zum Lernen und als Ausgangspunkt für eigene Addons, auch für eine KI. Es merkt sich Links und zeigt dabei jede wichtige Andockstelle der Addon-Schnittstelle **1.1**:

| Beispiel              | Datei                                                              |
| --------------------- | ------------------------------------------------------------------ |
| Manifest              | `addon.json`                                                       |
| Provider (Startpunkt) | `src/LesezeichenAddon.php`                                         |
| Eigene Tabelle        | `database/migrations/…_create_lesezeichen_links_table.php`, `src/Link.php` |
| Seite + Routen        | `resources/js/pages/Index.vue`, `routes/web.php`                   |
| Notiztyp „Quelle“     | `src/LesezeichenAddon.php` (`NoteTypes::register`)                 |
| Zusatzfeld an Person  | `src/LesezeichenAddon.php` (`NoteTypes::addField`)                 |
| Claude-Werkzeug       | `src/Tools/ListBookmarks.php`                                      |
| Export/Import-Block   | `src/Transfer.php`                                                 |
| Anleitungs-Kapitel    | `resources/handbook/lesezeichen.md`                                |
| Tests                 | `tests/LesezeichenTest.php`                                        |

Die verbindliche Beschreibung der Schnittstelle – was ein Addon nutzen darf und was nicht – steht in der Notes-Anleitung: [Eigenes Addon entwickeln](https://github.com/SEP777/notes/blob/main/resources/handbook/addon-entwicklung.md).

## Ausprobieren

In einer lokalen Notes-Installation:

```bash
git clone https://github.com/SEP777/notes-addon-starter.git addons/lesezeichen
npm run build
php artisan test --testsuite=Addons
```

Dann in Notes unter **System → Erweiterungen** einschalten (dabei läuft die Migration) und unter **Einstellungen → Erweiterungen** für das eigene Konto.

## Daraus ein eigenes Addon machen

1. Repository kopieren (nicht forken, wenn es ein eigenständiges Addon werden soll) und in `addons/<deine-id>` klonen. Die ID: Buchstabe vorn, dann a–z, 0–9 und `-`.
2. Überall `lesezeichen` durch deine ID ersetzen und `Lesezeichen` durch den Namen in StudlyCase:
   - `addon.json` (`id`, `name`, `description`, `version`)
   - Namespace `Addons\Lesezeichen` in `src/` und `tests/`, Dateiname `src/LesezeichenAddon.php`
   - Tabellen-Präfix `lesezeichen_`, Routen `/lesezeichen`, Seiten `lesezeichen::…`, Rate-Limit-Schlüssel
   - Kapitel `resources/handbook/lesezeichen.md`
3. Löschen, was du nicht brauchst – jede Andockstelle im Provider steht für sich.
4. `requires` in `addon.json` auf die niedrigste Schnittstelle setzen, deren Funktionen du nutzt (ohne `NoteTypes::addField` reicht `^1.0`).
5. Die Tests anpassen: zu jeder Route ein Test, der fremde Daten als gesperrt nachweist.

Ein leeres Gerüst ohne Beispiele gibt es auch: `php artisan notes:make-addon <id>` in Notes.

## Installieren auf dem Server

```bash
sudo -u notes git clone https://github.com/SEP777/notes-addon-starter.git /var/www/notes/addons/lesezeichen
```

Danach unter **System** aktualisieren (baut die Oberfläche neu) und das Addon unter **System → Erweiterungen** einschalten.

## Prüfung

Die GitHub-Action in `.github/workflows/tests.yml` holt den aktuellen Stand von Notes, legt das Addon nach `addons/lesezeichen` und führt Code-Stil, Lint, Typprüfung und die Tests aus – bei jedem Push und jeden Montag, damit auffällt, wenn eine neue Notes-Version das Addon bricht.
