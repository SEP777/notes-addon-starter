<?php

namespace Addons\Lesezeichen;

use App\Models\Folder;
use App\Models\Note;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

/**
 * Der Block „lesezeichen“ in Export und Import von Notes:
 * {"links": [{"url": "https://…", "title": "…"}]}.
 */
final class Transfer
{
    /**
     * Beim Export eines einzelnen Ordners ($root) bleiben die Lesezeichen
     * draußen – sie gehören zum Konto, nicht zu einem Ordner.
     *
     * @param  array<int, string>  $noteRefs
     * @return array{links: list<array{url: string, title: string}>}|null
     */
    public static function export(User $user, ?Folder $root, array $noteRefs): ?array
    {
        if ($root !== null) {
            return null;
        }
        $links = Link::of($user)->orderBy('id')->get()
            ->map(fn (Link $link) => ['url' => $link->url, 'title' => $link->title])->values()->all();

        return $links === [] ? null : ['links' => $links];
    }

    /**
     * Läuft in der Transaktion des Imports: Ein Fehler hier bricht den ganzen
     * Import ab, darum zuerst alles prüfen. Import legt immer neu an.
     *
     * @param  array<string, Note>  $notes
     */
    public static function import(User $user, mixed $block, array $notes): void
    {
        $validator = Validator::make(is_array($block) ? $block : [], [
            'links' => ['required', 'array', 'max:5000'],
            'links.*.url' => Link::rules()['url'],
            'links.*.title' => Link::rules()['title'],
        ]);
        if ($validator->fails()) {
            throw ValidationException::withMessages(['file' => 'Der Lesezeichen-Block ist ungültig: '.$validator->errors()->first()]);
        }
        foreach ($validator->validated()['links'] as $row) {
            Link::add($user, $row['url'], $row['title'] ?? null);
        }
    }
}
