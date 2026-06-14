<?php

namespace App\Events\Publications;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PublicationCreated
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public readonly int $publicationId,
        public readonly ?int $authorId = null,
    ) {}
}
