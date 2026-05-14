<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fruits extends Model
{
    //
    protected $fillable = [
        'name',
        'variety',
        'quantity',
        'price',
    ];

    
    
}
