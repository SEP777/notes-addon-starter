<?php

use Addons\Lesezeichen\Link;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Läuft schon hinter web, auth, verified und addon:lesezeichen –
// also nur für angemeldete Konten, die das Addon eingeschaltet haben.

Route::get('lesezeichen', function () {
    /** @var User $user */
    $user = auth()->user();

    return Inertia::render('lesezeichen::Index', [
        'links' => Link::of($user)->latest('id')->get(['id', 'url', 'title']),
    ]);
})->name('lesezeichen.index');

// Rate-Limits immer mit eigenem Schlüssel (dritter Wert).
Route::middleware('throttle:30,1,lesezeichen')->group(function () {
    Route::post('lesezeichen', function () {
        /** @var User $user */
        $user = auth()->user();
        $data = request()->validate(Link::rules(), [], ['url' => 'Adresse', 'title' => 'Titel']);
        Link::add($user, $data['url'], $data['title'] ?? null);

        return back();
    })->name('lesezeichen.store');

    Route::delete('lesezeichen/{link}', function (int $link) {
        /** @var User $user */
        $user = auth()->user();
        // Über das Konto gesucht: fremde Links gibt es für dieses Konto nicht (404).
        Link::of($user)->findOrFail($link)->delete();

        return back();
    })->whereNumber('link')->name('lesezeichen.destroy');
});
