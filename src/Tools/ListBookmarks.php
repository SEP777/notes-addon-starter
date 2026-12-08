<?php

namespace Addons\Lesezeichen\Tools;

use Addons\Lesezeichen\Link;
use App\Models\User;
use App\Support\Like;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

/**
 * Nur lesend. Ein Werkzeug, das etwas ändert, erbt stattdessen von
 * App\Mcp\Tools\WriteTool und prüft $this->denied($user).
 */
#[Name('list-bookmarks')]
#[Description('Gemerkte Links (Addon Lesezeichen) der Person, neueste zuerst, optional gefiltert nach einem Suchwort in Titel oder Adresse.')]
#[IsReadOnly]
class ListBookmarks extends Tool
{
    public function handle(Request $request): Response
    {
        $data = $request->validate([
            'query' => ['nullable', 'string', 'max:200'],
        ]);
        /** @var User $user */
        $user = $request->user();

        $query = Link::of($user)->latest('id')->limit(50);
        if (($data['query'] ?? '') !== '') {
            Like::where($query, ['title', 'url'], $data['query']);
        }
        $lines = $query->get()->map(fn (Link $link) => "- {$link->title} – {$link->url}")->all();

        return Response::text($lines === [] ? 'Keine Lesezeichen gefunden.' : "Lesezeichen:\n".implode("\n", $lines));
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'query' => $schema->string()->description('Suchwort in Titel oder Adresse (optional).'),
        ];
    }
}
