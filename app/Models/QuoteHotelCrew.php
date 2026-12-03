<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteHotelCrew extends Model
{
    protected $table = 'b0583_crew';

    protected $fillable = ['crew_name', 'phone_no', 'hired_on', 'station_name', 'skill_name', 'emergency_name'];

    protected $casts = ['hired_on' => 'date'];
}
