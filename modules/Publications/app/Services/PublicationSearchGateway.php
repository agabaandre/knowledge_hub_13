<?php

namespace Modules\Publications\Services;

use App\Contracts\Publications\PublicationSearchGatewayInterface;
use Modules\Publications\Models\Publication;

class PublicationSearchGateway implements PublicationSearchGatewayInterface
{
    public function search(string $query, array $filters = [], int $limit = 24): array
    {
        if ($query === '' && empty(array_filter($filters))) {
            return Publication::query()
                ->where('is_active', 'Active')
                ->orderByDesc('date_created')
                ->limit($limit)
                ->get()
                ->map(fn ($item) => $this->mapPublication($item))
                ->all();
        }

        if (config('scout.driver') && $query !== '') {
            try {
                $results = Publication::search($query)
                    ->take($limit)
                    ->get();

                if ($results->isNotEmpty()) {
                    return $results->map(fn ($item) => $this->mapPublication($item))->all();
                }
            } catch (\Throwable) {
                // fall through to SQL
            }
        }

        return Publication::query()
            ->where('is_active', 'Active')
            ->when($query !== '', function ($builder) use ($query) {
                $builder->where(function ($q) use ($query) {
                    $q->where('title', 'like', "%{$query}%")
                        ->orWhere('description', 'like', "%{$query}%");
                });
            })
            ->when($filters['year'] ?? null, fn ($b, $year) => $b->where('year_published', (int) $year))
            ->when($filters['category'] ?? null, fn ($b, $cat) => $b->where('publication_catgory_id', (int) $cat))
            ->orderByDesc('date_created')
            ->limit($limit)
            ->get()
            ->map(fn ($item) => $this->mapPublication($item))
            ->all();
    }

    /** @return array<string, mixed> */
    protected function mapPublication(Publication $item): array
    {
        return [
            'id' => $item->id,
            'title' => $item->title,
            'slug' => $item->slug,
            'description' => \Illuminate\Support\Str::limit(strip_tags((string) $item->description), 200),
            'year_published' => $item->year_published,
            'visits' => $item->visits,
            'is_featured' => (bool) $item->is_featured,
            'cover' => $item->cover,
        ];
    }
}
