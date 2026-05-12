<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Field extends Model
{
    protected $fillable = ['name', 'type', 'status', 'image_path'];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function rates()
    {
        return $this->hasMany(PriceRate::class, 'field_type', 'type');
    }
}
