<?php

namespace Modules\Publications\Listeners;

use App\Events\Publications\PublicationCreated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Laravel\Scout\Jobs\MakeSearchable;
use Modules\Publications\Models\Publication;

class DispatchSearchIndexOnPublicationCreated implements ShouldQueue
{
    public function handle(PublicationCreated $event): void
    {
        $publication = Publication::query()->find($event->publicationId);

        if ($publication && config('scout.driver')) {
            dispatch(new MakeSearchable(collect([$publication])));
        }
    }
}
