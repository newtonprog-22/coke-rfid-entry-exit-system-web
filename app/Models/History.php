<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class History extends Model
{
    protected $fillable =[
        'truck_id',
        'date_scan',
        'time_scan',
        'type',
        'location_code',
        'location',
        'station',
    ];

    public function truck(){
        return $this->belongsTo(Truck::class, 'truck_id');
    }
}
