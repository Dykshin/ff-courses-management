<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = ['name', 'phone', 'email', 'total_spent', 'notes'];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
