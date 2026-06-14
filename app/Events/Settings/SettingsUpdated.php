<?php

namespace App\Events\Settings;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SettingsUpdated
{
    use Dispatchable, SerializesModels;

    /** @param  array<string>  $changedKeys */
    public function __construct(
        public readonly array $changedKeys,
    ) {}
}
