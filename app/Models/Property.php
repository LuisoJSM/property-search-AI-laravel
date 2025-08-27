<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    
    protected $fillable = [
        'title',
        'description',
        'type',
        'operation',
        'price',
        'bedrooms',
        'bathrooms',
        'surface',
        'city',
        'neighborhood',
        'address',
        'garage',
        'elevator',
        'terrace',
        'furnished',
        'year_built',
    ];

    public function casts(): array
    {
        return [
        'garage' => 'boolean',
        'elevator' => 'boolean',
        'terrace' => 'boolean',
        'furnished' => 'boolean',
        'year_built' => 'integer',
        'price' => 'decimal:2',
        ];
    }


}
