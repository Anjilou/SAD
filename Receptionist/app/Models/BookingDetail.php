<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingDetail extends Model
{
    protected $primaryKey = "booking_detail_id";

    public function booking(){
        return $this->belongsTo(Booking::class, 'booking_id');
    }

    public function cottage(){
        return $this->belongsTo(Cottage::class, 'cottage_id');
    }
}
