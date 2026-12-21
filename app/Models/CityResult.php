<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CityResult extends Model
{
    protected $fillable = ['request_id', 'forum_name', 'card1', 'card2', 'card3', 'city_code'];
}
