<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteHotelCash extends Model
{
    protected $table = 'b0583_cash';

    protected $fillable = ['money_title', 'due_on', 'money_state', 'reference_code', 'receipt_sent', 'approved_flag'];

    protected $casts = ['due_on' => 'date', 'receipt_sent' => 'boolean', 'approved_flag' => 'boolean'];
}
