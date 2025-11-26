<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fuel extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'price', 'station_id'];

    public function station()
    {
        return $this->belongsTo(Station::class);
    }
}
