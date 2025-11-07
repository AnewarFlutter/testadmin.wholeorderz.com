<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    use HasFactory;
    protected $fillable = [
        'codeCommande',
        'codePanier',
        'branche',
        'idUser',
        'adresseBranche',
        'dateLivraison',
        'commentaire',
        'moyenPaiement',
        'etatPaiement',
        'nombreArticle',
        'sousTotal',
        'codePostal',
        'total',
        'totalTarifRegulier',
        'remiseTotale'
        
    ];
}
