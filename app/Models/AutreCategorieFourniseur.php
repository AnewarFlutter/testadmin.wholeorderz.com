<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AutreCategorieFourniseur extends Model
{
    use HasFactory;
    protected $fillable = [
        'idUser',
        'idAutreFournissseurCategorie',

    ];
}
