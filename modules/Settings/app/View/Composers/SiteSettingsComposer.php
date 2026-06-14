<?php

namespace Modules\Settings\View\Composers;

use App\Contracts\Settings\SettingRepositoryInterface;
use Illuminate\View\View;

class SiteSettingsComposer
{
    public function __construct(
        protected SettingRepositoryInterface $settings,
    ) {}

    public function compose(View $view): void
    {
        $view->with('siteSettings', $this->settings->getActive());
        $view->with('hubConfig', array_merge(config('hub', []), [
            'site_name' => data_get($this->settings->getActive(), 'site_name', config('hub.site_name')),
            'primary_color' => data_get($this->settings->getActive(), 'primary_color', config('hub.primary_color')),
            'secondary_color' => data_get($this->settings->getActive(), 'secondary_color', config('hub.secondary_color')),
        ]));
    }
}
