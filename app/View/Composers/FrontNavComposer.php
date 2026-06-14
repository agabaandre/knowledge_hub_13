<?php

namespace App\View\Composers;

use App\Contracts\Settings\SettingRepositoryInterface;
use App\Support\HubMedia;
use Illuminate\View\View;
use Modules\Publications\Models\DataCategory;
use Modules\Publications\Models\Tag;
use Modules\Settings\Models\StaticLink;

class FrontNavComposer
{
    public function __construct(
        protected SettingRepositoryInterface $settings,
    ) {}

    public function compose(View $view): void
    {
        $setting = $this->settings->getActive();

        $view->with('dataCategories', DataCategory::query()
            ->where('show_on_menu', 1)
            ->orderBy('category_name')
            ->get());

        $view->with('healthEmergencyTags', Tag::query()
            ->where('is_health_emergency', 1)
            ->orderBy('tag_text')
            ->limit(12)
            ->get());

        $view->with('staticLinks', StaticLink::query()
            ->orderBy('order')
            ->get());

        $view->with('logoUrl', HubMedia::logoUrl($setting));
        $view->with('menuIconsEnabled', (bool) ($setting->menu_icons_enabled ?? true));
        $view->with('navStyle', $setting->nav_style ?? 'colored');
        $view->with('logoScale', (int) ($setting->logo_scale ?? 80));
    }
}
