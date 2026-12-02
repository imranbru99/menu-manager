<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuManagerCash extends Model
{
    protected $table = 'b0082_cash';

    protected $fillable = ['money_title', 'issued_on', 'method_name', 'receipt_sent', 'late_fee', 'approved_flag'];

    protected $casts = ['issued_on' => 'date', 'receipt_sent' => 'boolean', 'late_fee' => 'decimal:2', 'approved_flag' => 'boolean'];
}
