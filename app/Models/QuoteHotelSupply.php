<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteHotelSupply extends Model
{
    protected $table = 'b0583_supply';

    protected $fillable = ['supplier_name', 'last_cost', 'next_delivery', 'quality_ok', 'tax_number', 'currency_code'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date', 'quality_ok' => 'boolean'];
}
