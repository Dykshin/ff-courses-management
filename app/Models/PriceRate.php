<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PriceRate extends Model
{
    protected $fillable = ['field_type', 'day_type', 'start_time', 'end_time', 'hourly_rate'];
}
