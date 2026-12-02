<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuManagerRecord extends Model
{
    protected $table = 'b0082_record';

    protected $fillable = ['dish_name', 'course_name', 'menu_price', 'prep_minutes', 'table_code', 'balance_due'];

    protected $casts = ['menu_price' => 'decimal:2', 'balance_due' => 'decimal:2'];
}
