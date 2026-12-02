<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Decision extends Model
{
    protected $table = 'decisions';

    protected $fillable = ['choice', 'took', 'left', 'reason'];

    protected $casts = [];
}
