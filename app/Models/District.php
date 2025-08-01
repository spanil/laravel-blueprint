<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class District extends Model
{
    function locations()
    {
        return $this->hasMany(Location::class);
    }

    function state()
    {
        return $this->belongsTo(State::class);
    }
}
