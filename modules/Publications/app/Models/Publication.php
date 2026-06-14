<?php

namespace Modules\Publications\Models;

use Illuminate\Database\Eloquent\Model;
use Laravel\Scout\Searchable;

class Publication extends Model
{
    use Searchable;

    protected $table = 'publication';

    protected $guarded = [];

    protected $casts = [
        'is_featured' => 'boolean',
        'date_created' => 'date',
        'content_updated_at' => 'datetime',
        'last_visited_at' => 'datetime',
    ];

    public function toSearchableArray(): array
    {
        return [
            'id' => $this->id,
            'title' => strip_tags((string) ($this->title ?? '')),
            'description' => strip_tags((string) ($this->description ?? '')),
            'slug' => $this->slug,
            'year_published' => $this->year_published,
            'is_featured' => (bool) $this->is_featured,
        ];
    }

    public function searchableAs(): string
    {
        return 'publications';
    }
}
