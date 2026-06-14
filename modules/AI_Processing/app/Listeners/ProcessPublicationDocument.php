<?php

namespace Modules\AI_Processing\Listeners;

use App\Events\Publications\PublicationDocumentUploaded;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;
use Modules\AI_Processing\Jobs\VectorizePublicationDocument;

class ProcessPublicationDocument implements ShouldQueue
{
    public function handle(PublicationDocumentUploaded $event): void
    {
        VectorizePublicationDocument::dispatch(
            $event->publicationId,
            $event->attachmentPath,
            $event->mimeType,
        );

        Log::info('AI_Processing queued vectorization', [
            'publication_id' => $event->publicationId,
            'path' => $event->attachmentPath,
        ]);
    }
}
