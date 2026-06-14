<?php

namespace App\Events\Settings;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AiSettingsUpdateRequested
{
    use Dispatchable, SerializesModels;

    /** @param  array<string, mixed>  $payload */
    public function __construct(
        public readonly array $payload,
        public readonly ?int $requestedBy = null,
    ) {}
}
