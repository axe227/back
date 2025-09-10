<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vignette extends Model
{
    use HasFactory;

    // Le nom de la table (optionnel si c’est "vignettes")
    protected $table = 'vignettes';

    // Les champs qui peuvent être insérés/mis à jour
    protected $fillable = [
        'nom_prenom',
        'immatriculation',
        'numero_quittance',
        'date_vente',
        'montant',
        'serie',
        'date_expiration',
        'taxe',
    ];

    // Si ta table n'a pas created_at / updated_at, ajoute :
    // public $timestamps = false;
}
