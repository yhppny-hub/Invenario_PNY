<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = [
        'code',
        'description',
        'stock',
        'categories',
        'extent',
        'warehouse',
        'date_products',
    ];

    protected $casts = [
        'date_products' => 'date', // Y-m-d
    ];

    // Normaliza la descripción: cada palabra con inicial mayúscula y resto minúsculas.
    protected function description(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => Str::of((string) $value)
                ->squish()   // quita espacios dobles y recorta
                ->upper()    // 🔒 MAYÚSCULAS (UTF-8 seguro)
                ->toString()
        );
    }

    public function movements()
    {
        return $this->hasMany(Movement::class);
    }
}
