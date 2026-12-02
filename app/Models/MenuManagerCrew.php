<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuManagerCrew extends Model
{
    protected $table = 'b0082_crew';

    protected $fillable = ['crew_name', 'hourly_rate', 'phone_no', 'hours_week', 'station_name', 'review_on'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'review_on' => 'date'];
}
