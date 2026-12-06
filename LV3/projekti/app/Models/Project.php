<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Project extends Model
{
    // user_id (voditelj) namjerno nije u fillable: postavlja se samo u controlleru
    protected $fillable = [
        'naziv',
        'opis',
        'cijena',
        'obavljeni_poslovi',
        'datum_pocetka',
        'datum_zavrsetka',
    ];

    protected $casts = [
        'cijena'          => 'decimal:2',
        'datum_pocetka'   => 'date',
        'datum_zavrsetka' => 'date',
    ];

    // Voditelj projekta (osoba koja je otvorila projekt)
    public function voditelj(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Članovi projektnog tima
    public function clanovi(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'project_user')->withTimestamps();
    }

    public function jeVoditelj(User $user): bool
    {
        return $this->user_id === $user->id;
    }

    public function jeClan(User $user): bool
    {
        return $this->clanovi->contains('id', $user->id);
    }
}