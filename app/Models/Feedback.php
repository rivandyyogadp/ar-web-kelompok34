<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    // Nama tabel ditulis eksplisit karena "feedback" dianggap kata tak terhitung oleh Laravel.
    protected $table = 'feedbacks';

    protected $fillable = ['request_id', 'name', 'rating', 'comment'];
}
