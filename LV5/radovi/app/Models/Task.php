<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Task extends Model
{
    // vrijednost u bazi => ključ za prijevod
    public const TIPOVI = [
        'strucni'       => 'Professional study',
        'preddiplomski' => 'Undergraduate study',
        'diplomski'     => 'Graduate study',
    ];

    // user_id i accepted_student_id se postavljaju samo u controllerima
    protected $fillable = ['naziv_rada', 'naziv_rada_en', 'zadatak_rada', 'tip_studija'];

    public function nastavnik(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function prihvaceniStudent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'accepted_student_id');
    }

    public function prijave(): HasMany
    {
        return $this->hasMany(Prijava::class);
    }

    // Naziv na jeziku koji je trenutno odabran
    public function naziv(): string
    {
        return app()->getLocale() === 'en' && $this->naziv_rada_en
            ? $this->naziv_rada_en
            : $this->naziv_rada;
    }

    public function tip(): string
    {
        return __(self::TIPOVI[$this->tip_studija] ?? $this->tip_studija);
    }
}