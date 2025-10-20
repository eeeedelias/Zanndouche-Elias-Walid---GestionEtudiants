<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cours extends Model
{

    // Commande pour creez un modele Cours
    // php artisan make:model Cours

    protected $table = 'cours';

    protected $fillable = [
        'titre',
        'description',
    ];

    public function etudiants()
    {
        return $this->belongsToMany(Etudiant::class, 'cours_etudiant');
    }
}
