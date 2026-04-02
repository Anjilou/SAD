<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $primaryKey = 'customer_id';

    //relationship niya
    public function booking(){
        return $this->hasOne(Booking::class, 'customer_id');
    }

}
