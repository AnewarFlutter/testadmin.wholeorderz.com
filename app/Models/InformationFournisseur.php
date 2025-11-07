<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InformationFournisseur extends Model
{
    use HasFactory;
    protected $fillable = [
        'idUser',
        'nomcommercial',
        'nomFournisseur',
        'idFournissseurCategorie',
        'nomPays',
        'idZone',
        'adresse',
        'codePays',
        'telephone',
        'codeFournisseur',
        'carteNationnale',
        'papierEntreprise',
        'statusDemande',
    ];
}
