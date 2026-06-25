<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = [

        'tipo',
        'quantità',
        'nome',
        'acquistato il',
        'costo',
        'descrizione'


    ];


}
