<?php

namespace Modules\Publications\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    protected $table = 'tags';

    public $timestamps = false;

    protected $casts = [
        'is_health_emergency' => 'boolean',
    ];
}
