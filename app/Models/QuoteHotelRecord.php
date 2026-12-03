<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteHotelRecord extends Model
{
    protected $table = 'b0583_record';

    protected $fillable = ['folio_no', 'room_code', 'arrive_on', 'follow_up_on', 'condition_note', 'renewal_on'];

    protected $casts = ['arrive_on' => 'date', 'follow_up_on' => 'date', 'renewal_on' => 'date'];
}
