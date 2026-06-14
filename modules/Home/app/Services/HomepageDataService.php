<?php

namespace Modules\Home\Services;

use App\Contracts\Settings\SettingRepositoryInterface;
use Illuminate\Support\Collection;
use Modules\Home\Models\Event;
use Modules\Publications\Models\Publication;
use Modules\Publications\Models\Tag;

class HomepageDataService
{
    public function __construct(
        protected SettingRepositoryInterface $settings,
    ) {}

    public function build(): array
    {
        $setting = $this->settings->getActive();

        return [
            'featured' => $this->featuredPublications($setting),
            'initiatives' => $this->initiatives(),
            'events' => $this->upcomingEvents($setting),
            'recent' => $this->recentPublications($setting),
            'healthEmergencies' => Tag::query()->where('is_health_emergency', 1)->orderBy('tag_text')->limit(8)->get(),
            'categories' => $this->exploreCategories(),
            'showFeatured' => (bool) ($setting->show_featured ?? true),
            'showEvents' => (bool) ($setting->show_events ?? true),
            'showTopSearches' => (bool) ($setting->show_top_searches ?? true),
            'showHealthThemes' => (bool) ($setting->show_health_themes ?? true),
            'sectionTitles' => [
                'recommended' => $setting->section_title_recommended ?? 'Recommended resources',
                'top_searches' => $setting->section_title_top_searches ?? 'Top searches',
                'flagship' => $setting->section_title_flagship_initiatives ?? 'Flagship initiatives',
                'health_themes' => $setting->section_title_health_themes ?? 'Health themes',
            ],
        ];
    }

    protected function featuredPublications(?object $setting): Collection
    {
        if (! ($setting->show_featured ?? true)) {
            return collect();
        }

        return Publication::query()
            ->where('is_active', 'Active')
            ->where('is_featured', 1)
            ->orderByDesc('date_created')
            ->limit(6)
            ->get();
    }

    protected function initiatives(): Collection
    {
        return Publication::query()
            ->where('is_active', 'Active')
            ->where('publication_catgory_id', 10)
            ->orderByDesc('date_created')
            ->limit(6)
            ->get();
    }

    protected function upcomingEvents(?object $setting): Collection
    {
        if (! ($setting->show_events ?? true)) {
            return collect();
        }

        return Event::query()
            ->where(function ($q) {
                $q->where('status', 'active')->orWhereNull('status');
            })
            ->where(function ($q) {
                $q->whereNull('enddate')->orWhereDate('enddate', '>=', now()->toDateString());
            })
            ->orderBy('startdate')
            ->limit(12)
            ->get();
    }

    protected function recentPublications(?object $setting): Collection
    {
        if (! ($setting->show_top_searches ?? true)) {
            return collect();
        }

        return Publication::query()
            ->where('is_active', 'Active')
            ->orderByDesc('visits')
            ->limit(8)
            ->get();
    }

    /** @return list<array{title: string, description: string, href: string, icon: string}> */
    protected function exploreCategories(): array
    {
        return [
            ['title' => 'Health Topics', 'description' => 'Browse thematic health areas and priorities.', 'href' => url('/health-topics'), 'icon' => 'fa-heart-pulse'],
            ['title' => 'Resource Sources', 'description' => 'Find publications by data source and category.', 'href' => route('search.landing'), 'icon' => 'fa-book'],
            ['title' => 'Geographical Coverage', 'description' => 'Explore resources by country and region.', 'href' => url('/countries'), 'icon' => 'fa-globe-africa'],
            ['title' => 'Forums', 'description' => 'Join discussions with peers across the continent.', 'href' => route('forums.index'), 'icon' => 'fa-comments'],
        ];
    }
}
