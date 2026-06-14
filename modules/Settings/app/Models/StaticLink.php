<?php

namespace Modules\Settings\Models;

use Illuminate\Database\Eloquent\Model;

class StaticLink extends Model
{
    protected $table = 'static_links';

    protected $casts = [
        'open_in_new_tab' => 'boolean',
    ];
}
