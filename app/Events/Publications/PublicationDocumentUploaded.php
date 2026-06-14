<?php

namespace App\Events\Publications;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PublicationDocumentUploaded
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public readonly int $publicationId,
        public readonly string $attachmentPath,
        public readonly ?string $mimeType = null,
        public readonly ?int $uploadedBy = null,
    ) {}
}
