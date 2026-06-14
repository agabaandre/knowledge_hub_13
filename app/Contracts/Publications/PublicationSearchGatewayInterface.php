<?php

namespace App\Contracts\Publications;

interface PublicationSearchGatewayInterface
{
    /**
     * @param  array<string, mixed>  $filters
     * @return array<int, array<string, mixed>>
     */
    public function search(string $query, array $filters = [], int $limit = 24): array;
}
