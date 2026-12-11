<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RoulettePlayer extends Model
{
    protected $fillable = ['roulette_session_id', 'slot', 'name', 'role_id', 'request_id', 'rotation'];

    public function session(): BelongsTo
    {
        return $this->belongsTo(RouletteSession::class, 'roulette_session_id');
    }
}
