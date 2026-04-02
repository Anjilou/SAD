<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $primaryKey = "sale_id";

    public function booking(){
        return $this->belongsTo(Booking::class, 'booking_id');
    }
}
