<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InformationEntreprise extends Model
{
    use HasFactory;
    protected $fillable = [
        'idUser',
        'nomCommercial',
        'nomEntreprise',
        'idEntrepriseCategorie',
        'nomPays',
        'adresse',
        'codePays',
        'telephone',
        'codeEntreprise',
        'carteNationnale',
        'papierEntreprise',
        'statusDemande',
    ];
}
