<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuManagerParty extends Model
{
    protected $table = 'b0082_party';

    protected $fillable = ['guest_name', 'favourite_dish', 'cover_count', 'house_account', 'city_name', 'opened_on'];

    protected $casts = ['house_account' => 'boolean', 'opened_on' => 'date'];
}
