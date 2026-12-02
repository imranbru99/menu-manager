<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuManagerSupply extends Model
{
    protected $table = 'b0082_supply';

    protected $fillable = ['supplier_name', 'pack_qty', 'lead_days', 'next_delivery', 'min_order', 'currency_code'];

    protected $casts = ['next_delivery' => 'date'];
}
