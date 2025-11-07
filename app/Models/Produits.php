<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produits extends Model
{
    use HasFactory;
    protected $fillable = [
    'idUser',
    'nomProduit',
    'idCategorieProduit',
    'descriptionProduit',
    'idGalerieImage',
    'tarifRegulier',
    'tarifPromo',
    'dateDebut',
    'dateFin',
    'codeProduitSysteme',
    'codeUGS',
    'quantiteEnStock',
    'etatSuiviQuantite',
    'etatStock',
    'idUniteMesure',
    'seuilStockFaible',
    'autoriserAvis',
    'etatPublication',
    'etatCommande',
    'etatEnregistrement',
    'etatDelete'
];

public function categorie()
{
    return $this->belongsTo(CategoryProduct::class, 'idCategorieProduit');
}

}
