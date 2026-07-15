<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Parametre extends Model
{
    protected $fillable = [
        'heure_debut_travail',
        'heure_fin_travail',
        'tolerance_retard_minutes',
        'nom_entreprise',
    ];

    public static function actuel(): self
    {
        return self::first() ?? self::create([]);
    }
}
