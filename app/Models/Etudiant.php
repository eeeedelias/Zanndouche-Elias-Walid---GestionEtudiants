<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{

    // Commande pour creez un modele Etudiant
    // php artisan make:model Etudiant


    protected $table = 'etudiants';

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'age',
    ];

    public function cours()
    {
        return $this->belongsToMany(Cours::class, 'cours_etudiant');
    }
}
