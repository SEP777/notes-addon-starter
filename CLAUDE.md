# CLAUDE.md – Notes-Addon „Lesezeichen“ (Starter)

Ein Addon für Notes. Es läuft nur innerhalb einer Notes-Installation unter `addons/lesezeichen`.

## Vor jeder Änderung lesen

Die Addon-Schnittstelle (Version 1.1) ist verbindlich beschrieben in Notes unter `resources/handbook/addon-entwicklung.md` (auch auf GitHub: https://github.com/SEP777/notes/blob/main/resources/handbook/addon-entwicklung.md). Nur was dort steht, darf genutzt werden; alles andere unter `App\` ist intern.

## Regeln

- `requires` in `addon.json` = niedrigste Schnittstelle, deren Funktionen genutzt werden.
- Eigene Tabellen nur mit Präfix `lesezeichen_`, jede mit `user_id` (Fremdschlüssel mit `cascadeOnDelete` und eigenem Index); `user_id` nie massenzuweisbar.
- Jede Abfrage auf den angemeldeten Nutzer begrenzen (`Link::of($user)`); zu jeder Route ein Test, der fremde Daten als gesperrt nachweist.
- Nie Kerntabellen oder Kern-Dateien ändern, keine Shell-Befehle, kein ungeprüftes HTML, keine Notizinhalte oder Passwörter in Logs.
- Rate-Limits mit eigenem Schlüssel: `throttle:N,1,lesezeichen`.
- Texte auf Deutsch, mobil zuerst (Tippflächen ab 44 px, Eingaben 16 px), Hell- und Dunkelmodus, Akzentfarben über `amber`.
- Jede Änderung im Kapitel `resources/handbook/lesezeichen.md` beschreiben.

## Prüfen

In Notes: `php artisan test --testsuite=Addons`, `vendor/bin/pint addons/lesezeichen`, `npm run check:fix`, `npm run types:check`.
