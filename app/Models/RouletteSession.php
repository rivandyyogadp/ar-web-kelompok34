<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RouletteSession extends Model
{
    protected $fillable = ['public_id', 'forum_name'];

    /** Satu sesi punya banyak pemain (relasi 1-ke-banyak). */
    public function players(): HasMany
    {
        return $this->hasMany(RoulettePlayer::class)->orderBy('slot');
    }
}
