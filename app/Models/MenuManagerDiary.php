<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuManagerDiary extends Model
{
    protected $table = 'b0082_diary';

    protected $fillable = ['entry_title', 'owner_name', 'closed_flag', 'severity', 'witness_name', 'public_flag'];

    protected $casts = ['closed_flag' => 'boolean', 'public_flag' => 'boolean'];
}
