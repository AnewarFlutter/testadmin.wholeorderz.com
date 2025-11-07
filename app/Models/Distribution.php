<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Distribution extends Model
{
    use HasFactory;
     protected $fillable = [
        'idCommande',
        'idFournisseur',
        'idProduit',
        'idClient',
        'quantite',
        'status'
    ];
}
