<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cottage extends Model
{
    protected $primaryKey = "cottage_id";

    public function bookingDetail(){
        return $this->hasMany(BookingDetail::class, 'cottage_id');
    }
}
