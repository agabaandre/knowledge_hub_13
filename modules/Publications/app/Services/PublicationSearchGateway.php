<?php

namespace Modules\Publications\Services;

use App\Contracts\Publications\PublicationSearchGatewayInterface;
use Modules\Publications\Models\Publication;

class PublicationSearchGateway implements PublicationSearchGatewayInterface
{
    public function search(string $query, array $filters = [], int $limit = 24): array
    {
        $results = Publication::search($query)
            ->when($filters['year'] ?? null, fn ($builder, $year) => $builder->where('year_published', (int) $year))
            ->take($limit)
            ->get();

        return $results->map(fn ($item) => [
            'id' => $item->id,
            'title' => $item->title,
            'slug' => $item->slug,
            'description' => \Illuminate\Support\Str::limit(strip_tags((string) $item->description), 200),
            'year_published' => $item->year_published,
        ])->all();
    }
}
