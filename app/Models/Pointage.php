<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Pointage extends Model
{
    protected $fillable = [
        'user_id',
        'date',
        'heure_arrivee',
        'heure_depart',
        'statut',
        'retard_minutes',
        'commentaire',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function pointerArrivee(User $user): self
    {
        $parametre = Parametre::actuel();
        $now = Carbon::now();

        $pointage = self::firstOrNew([
            'user_id' => $user->id,
            'date' => $now->toDateString(),
        ]);

        if ($pointage->heure_arrivee) {
            return $pointage;
        }

        $heureLimite = Carbon::parse($now->toDateString().' '.$parametre->heure_debut_travail)
            ->addMinutes($parametre->tolerance_retard_minutes);

        $pointage->heure_arrivee = $now->toTimeString();
        $pointage->retard_minutes = $now->greaterThan($heureLimite) ? (int) round(abs($now->diffInMinutes($heureLimite))) : 0;
        $pointage->statut = $pointage->retard_minutes > 0 ? 'retard' : 'present';
        $pointage->save();

        return $pointage;
    }

    public static function pointerDepart(User $user): ?self
    {
        $pointage = self::where('user_id', $user->id)
            ->whereDate('date', Carbon::today())
            ->first();

        if (! $pointage || ! $pointage->heure_arrivee) {
            return $pointage;
        }

        $pointage->heure_depart = Carbon::now()->toTimeString();
        $pointage->save();

        return $pointage;
    }
}
