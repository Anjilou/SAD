<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $primaryKey = "booking_id";

    public function customer(){
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function payment(){
        return $this->hasOne(Payment::class, 'booking_id');
    }

    public function bookingDetail(){
        return $this->hasMany(BookingDetail::class, 'booking_id');
    }

    public function sale(){
        return $this->hasOne(Sale::class, 'booking_id');
    }
}
