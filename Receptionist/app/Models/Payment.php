<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $primaryKey = "payment_id";

    public function booking(){
        return $this->belongsTo(Booking::class, 'booking_id');
    }
}
