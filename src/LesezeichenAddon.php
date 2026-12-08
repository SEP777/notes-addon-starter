<?php

namespace Addons\Lesezeichen;

use Addons\Lesezeichen\Tools\ListBookmarks;
use App\Actions\Help\LoadHandbook;
use App\Actions\Transfer\NotesFormat;
use App\Addons\Addon;
use App\Mcp\Servers\NotesServer;
use App\Support\NoteTypes;

/**
 * Startpunkt des Addons: ein normaler Laravel-Service-Provider. Notes lädt
 * ihn nur, solange der Admin das Addon eingeschaltet hat; was er beisteuert,
 * sieht nur, wer es unter Einstellungen → Erweiterungen eingeschaltet hat.
 *
 * Jeder Block unten zeigt eine Andockstelle der Addon-Schnittstelle
 * (Kapitel „Eigenes Addon entwickeln“ in der Notes-Anleitung).
 */
class LesezeichenAddon extends Addon
{
    public function boot(): void
    {
        // 1. Eine eigene Seite: Link in Seitenleiste und Befehlspalette, „öffne Lesezeichen“ per Sprache.
        $this->slot('sidebar', ['label' => 'Lesezeichen', 'href' => '/lesezeichen']);
        $this->slot('palette', ['label' => 'Lesezeichen öffnen', 'href' => '/lesezeichen']);
        $this->voice('lesezeichen', '/lesezeichen', 'Lesezeichen');

        // 2. Ein eigener Notiztyp: „Quelle“ für Artikel, Bücher oder Videos.
        //    Der Schlüssel des Typs beginnt mit der Addon-ID, damit nichts kollidiert;
        //    die Feldnamen gehören nur diesem Typ und sind frei.
        NoteTypes::register('lesezeichen-quelle', [
            'label' => 'Quelle',
            'selectable' => true,
            'fields' => [
                'url' => ['label' => 'Adresse', 'kind' => 'text'],
                'author' => ['label' => 'Autor', 'kind' => 'text'],
                'kind' => ['label' => 'Art', 'kind' => 'choice', 'options' => ['Artikel', 'Buch', 'Video', 'Podcast']],
                'read' => ['label' => 'Gelesen', 'kind' => 'bool'],
            ],
        ]);

        // 3. Ein Zusatzfeld an einem eingebauten Typ (ab Schnittstelle 1.1):
        //    Personen bekommen eine Website. Feste Felder lassen sich so nie ersetzen.
        NoteTypes::addField('person', 'lesezeichen_website', ['label' => 'Website', 'kind' => 'text']);

        // 4. Ein Claude-Werkzeug: Claude kann die Lesezeichen lesen.
        NotesServer::register(ListBookmarks::class);

        // 5. Ein eigener Block in Export und Import.
        NotesFormat::register('lesezeichen', Transfer::export(...), Transfer::import(...));

        // 6. Ein eigenes Kapitel in der Anleitung.
        LoadHandbook::register(
            'lesezeichen',
            'Lesezeichen',
            'Links merken und wiederfinden',
            $this->manifest->path.'/resources/handbook/lesezeichen.md',
        );

        // Weitere Andockstellen (siehe Anleitung):
        // $this->slot('note-menu', ['component' => 'NoteMenuItem']);   // resources/js/components/NoteMenuItem.vue
        // $this->feature('Lesezeichen', 'Ein Satz für die Startseite.');
        // \Illuminate\Support\Facades\Event::listen(\App\Events\NoteDeleted::class, fn ($e) => …);
    }
}
