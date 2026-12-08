<?php

declare(strict_types=1);

use Addons\Lesezeichen\Link;
use Addons\Lesezeichen\Tools\ListBookmarks;
use App\Actions\Transfer\ExportNotes;
use App\Actions\Transfer\ImportNotes;
use App\Mcp\Servers\NotesServer;
use App\Models\Note;
use App\Models\User;
use App\Support\NoteTypes;
use Illuminate\Validation\ValidationException;

// Läuft mit `php artisan test` in Notes (Testsuite „Addons“).

it('shows the page only to accounts that switched the addon on', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();
    useAddon('lesezeichen', $user);

    $this->actingAs($user)->post('/lesezeichen', ['url' => 'https://example.org/artikel', 'title' => 'Ein Artikel'])->assertRedirect();
    $this->actingAs($user)->get('/lesezeichen')->assertOk()
        ->assertInertia(fn ($page) => $page->component('lesezeichen::Index', false)
            ->where('links.0.title', 'Ein Artikel')
            ->where('links.0.url', 'https://example.org/artikel'));

    $this->actingAs($other)->get('/lesezeichen')->assertNotFound();
});

it('takes the address as title and accepts only http and https', function () {
    $user = User::factory()->create();
    useAddon('lesezeichen', $user);

    $this->actingAs($user)->post('/lesezeichen', ['url' => 'https://example.org'])->assertRedirect();
    expect(Link::of($user)->sole()->title)->toBe('https://example.org');

    $this->actingAs($user)->post('/lesezeichen', ['url' => 'javascript:alert(1)'])->assertSessionHasErrors('url');
    $this->actingAs($user)->post('/lesezeichen', ['url' => 'keine Adresse'])->assertSessionHasErrors('url');
    expect(Link::of($user)->count())->toBe(1);
});

it('never lets one account delete or see the links of another', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    useAddon('lesezeichen', $owner, $other);
    $link = Link::add($owner, 'https://example.org', 'Privat');

    $this->actingAs($other)->delete("/lesezeichen/{$link->id}")->assertNotFound();
    $this->actingAs($other)->get('/lesezeichen')
        ->assertInertia(fn ($page) => $page->where('links', []));
    expect($link->fresh())->not->toBeNull();

    $this->actingAs($owner)->delete("/lesezeichen/{$link->id}")->assertRedirect();
    expect($link->fresh())->toBeNull();
});

it('adds the note type "Quelle" and a website field to persons', function () {
    $user = User::factory()->create();
    useAddon('lesezeichen', $user);

    expect(NoteTypes::selectable($user))->toContain('lesezeichen-quelle')
        ->and(NoteTypes::fields('person'))->toHaveKey('lesezeichen_website');

    $note = Note::factory()->for($user)->create();
    $this->actingAs($user)->patchJson(route('notes.update', $note), [
        'type' => 'lesezeichen-quelle',
        'properties' => ['url' => 'https://example.org', 'kind' => 'Artikel', 'read' => true],
    ])->assertOk();

    expect($note->fresh()->properties)->toBe(['url' => 'https://example.org', 'kind' => 'Artikel', 'read' => true]);
});

it('lets Claude read the links of the account only', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();
    useAddon('lesezeichen', $user, $other);
    Link::add($user, 'https://example.org/rezept', 'Rezept Pizza');
    Link::add($user, 'https://example.org/sport', 'Sport');
    Link::add($other, 'https://example.org/geheim', 'Geheim');

    NotesServer::actingAs($user)->tool(ListBookmarks::class, ['query' => 'Rezept'])
        ->assertOk()->assertSee('Rezept Pizza')->assertDontSee('Sport')->assertDontSee('Geheim');
});

it('exports the links and imports them into another account', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();
    useAddon('lesezeichen', $user, $other);
    Link::add($user, 'https://example.org', 'Beispiel');

    $data = json_decode(json_encode(app(ExportNotes::class)->handle($user)), true);
    expect($data['addons']['lesezeichen'])->toBe(['links' => [['url' => 'https://example.org', 'title' => 'Beispiel']]]);

    app(ImportNotes::class)->handle($other, $data);
    expect(Link::of($other)->pluck('title')->all())->toBe(['Beispiel']);

    // A broken block stops the whole import.
    $data['addons']['lesezeichen'] = ['links' => [['url' => 'javascript:alert(1)']]];
    expect(fn () => app(ImportNotes::class)->handle($other, $data))->toThrow(ValidationException::class);
    expect(Link::of($other)->count())->toBe(1);
});
