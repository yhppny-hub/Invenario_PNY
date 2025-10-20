<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Computation extends Model
{

    protected $fillable = [
        'requisition',
        'brand',
        'serial_s/n',
        'type',
        'status',
    ];

    public function movements()
    {
        return $this->hasMany(ComputedMovement::class);
    }

    // Acceso seguro al campo con slash
    public function getSerialAttribute()
    {
        return $this->{'serial_s/n'} ?? null;
    }

    // Scopes
    public function scopeAvailable($q)
    {
        return $q->where('status', 'disponible');
    }
    public function scopeOccupied($q)
    {
        return $q->where('status', 'ocupado');
    }
}
