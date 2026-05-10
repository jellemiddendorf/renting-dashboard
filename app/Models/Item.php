<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    // mogen ingevuld worden via formulieren
    protected $fillable = [
        'name',
        'description',
        'status',
        'price_per_day',
        'image',
    ];
}
