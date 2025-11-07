<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EntrepriseCat extends Model
{
    use HasFactory;
    protected $fillable = [
        'entreprise_categorie',
        'codeEntreprise'
    ];
}
