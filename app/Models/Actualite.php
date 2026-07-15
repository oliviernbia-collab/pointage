<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Actualite extends Model
{
    protected $fillable = [
        'titre',
        'description',
        'image',
        'date_publication',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'date_publication' => 'date',
        ];
    }

    public function auteur()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
