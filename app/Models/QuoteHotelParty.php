<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteHotelParty extends Model
{
    protected $table = 'b0583_party';

    protected $fillable = ['guest_name', 'folio_no', 'nights', 'channel_name', 'tax_amount', 'approved_flag'];

    protected $casts = ['tax_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
