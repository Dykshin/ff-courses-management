<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = ['customer_id', 'field_id', 'date', 'start_time', 'end_time', 'total_price', 'status'];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function field()
    {
        return $this->belongsTo(Field::class);
    }
}
