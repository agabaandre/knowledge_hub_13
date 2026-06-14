<?php

namespace Modules\Publications\Models;

use Illuminate\Database\Eloquent\Model;

class DataCategory extends Model
{
    protected $table = 'data_categories';

    protected $casts = [
        'show_on_menu' => 'boolean',
        'is_special' => 'boolean',
        'is_dashboard' => 'boolean',
    ];
}
