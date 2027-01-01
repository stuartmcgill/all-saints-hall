<?php

namespace App\Providers;

use A17\Twill\Facades\TwillAppSettings;
use A17\Twill\Services\Settings\SettingsGroup;
use Illuminate\Support\ServiceProvider;
use A17\Twill\Facades\TwillNavigation;
use A17\Twill\View\Components\Navigation\NavigationLink;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        TwillAppSettings::registerSettingsGroups(
            SettingsGroup::make()->name('seo')->label('SEO'),
        );
    }

    public function boot()
    {
        TwillNavigation::addLink(
            NavigationLink::make()->forModule('pages')
        );
        TwillNavigation::addLink(
            NavigationLink::make()->forModule('rooms')
        );
        TwillNavigation::addLink(
            NavigationLink::make()->forModule('menuItems')->title('Menu')
        );
        TwillNavigation::addLink(
            NavigationLink::make()->forModule('reservations')
        );

        TwillNavigation::addLink(
            NavigationLink::make()->forRoute('twill.calendar.index')->title('Calendar')
        );

        TwillAppSettings::registerSettingsGroup(
            SettingsGroup::make()->name('homepage')->label('Homepage')
        );
    }
}
