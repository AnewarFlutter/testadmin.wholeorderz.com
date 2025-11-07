<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Couverture extends Model
{
    use HasFactory;

    protected $fillable = [
        'imageCouverture',
        'idUser',
        'bio',
        'jourDebutOuvrable',
        'jourFinOuvrable',
        ];
}
