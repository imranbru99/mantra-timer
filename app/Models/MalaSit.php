<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MalaSit extends Model
{
    protected $table = 'mala_sits';

    protected $fillable = ['mantra_name', 'sat_on', 'bead_count', 'minutes', 'broken', 'place_name', 'note'];

    protected $casts = ['sat_on' => 'date', 'broken' => 'boolean'];
}
