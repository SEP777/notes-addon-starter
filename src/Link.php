<?php

namespace Addons\Lesezeichen;

use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Ein gemerkter Link. Gehört immer einem Konto: user_id ist nicht
 * massenzuweisbar und wird beim Anlegen von Hand gesetzt.
 *
 * @property int $id
 * @property int $user_id
 * @property string $url
 * @property string $title
 */
#[Fillable(['url', 'title'])]
class Link extends Model
{
    // Eigene Tabellen tragen immer die Addon-ID als Präfix.
    protected $table = 'lesezeichen_links';

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Die Links eines Kontos – jede Abfrage läuft hierüber.
     *
     * @return Builder<self>
     */
    public static function of(User $user): Builder
    {
        return self::query()->where('user_id', $user->id);
    }

    /**
     * Regeln für einen neuen Link: nur http(s), nie javascript: oder data:.
     *
     * @return array<string, list<string>>
     */
    public static function rules(): array
    {
        return [
            'url' => ['required', 'string', 'max:2000', 'url:http,https'],
            'title' => ['nullable', 'string', 'max:200'],
        ];
    }

    /** Legt einen Link für das Konto an; ohne Titel wird die Adresse zum Titel. */
    public static function add(User $user, string $url, ?string $title): self
    {
        $link = new self(['url' => $url, 'title' => trim((string) $title) !== '' ? trim((string) $title) : $url]);
        $link->user_id = $user->id;
        $link->save();

        return $link;
    }
}
