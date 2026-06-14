<?php

namespace App\Events\Search;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SearchPerformed
{
    use Dispatchable, SerializesModels;

    /** @param  array<string, mixed>  $filters */
    public function __construct(
        public readonly string $query,
        public readonly int $resultCount,
        public readonly array $filters = [],
        public readonly ?int $userId = null,
    ) {}
}
