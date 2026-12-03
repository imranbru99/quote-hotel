<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteHotelDiary extends Model
{
    protected $table = 'b0583_diary';

    protected $fillable = ['entry_title', 'follow_up_on', 'closed_flag', 'entry_body', 'severity', 'witness_name'];

    protected $casts = ['follow_up_on' => 'date', 'closed_flag' => 'boolean'];
}
