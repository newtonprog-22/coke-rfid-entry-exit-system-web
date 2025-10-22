<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Truck extends Model
{
    protected $fillable =[
        'rfid',
        'vehicle_id',
        'plate_no',
        'capacity',
        'agent',
        'location_code',
        'location',
        'provider',
    ];

    public function histories(){
        return $this->hasMany(History::class, 'truck_id');
    }

}
