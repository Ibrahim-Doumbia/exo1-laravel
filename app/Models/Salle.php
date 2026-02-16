<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Salle extends Model
{
    use HasFactory;
    //table salle
    protected $fillable = [
        'intitule',
        'capacite',
        'equipements',
        'description'
    ];
}
