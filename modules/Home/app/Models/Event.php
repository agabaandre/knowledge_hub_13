<?php

namespace Modules\Home\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $table = 'events';

    protected $casts = [
        'startdate' => 'datetime',
        'enddate' => 'datetime',
    ];
}
