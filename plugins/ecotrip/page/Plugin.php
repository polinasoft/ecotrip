<?php namespace Ecotrip\Page;

use Backend;
use System\Classes\PluginBase;

class Plugin extends PluginBase
{
    public function pluginDetails()
    {
        return [
            'name' => 'Page',
            'description' => 'Quản lý nội dung trang chủ và hero.',
            'author' => 'Ecotrip',
            'icon' => 'icon-file-text-o',
        ];
    }

    public function registerComponents()
    {
        return [
            \Ecotrip\Page\Components\HomeHero::class => 'homeHero',
        ];
    }

    public function registerPermissions()
    {
        return [
            'ecotrip.page.manage_homepage' => [
                'tab' => 'Page',
                'label' => 'Quản lý hero trang chủ',
            ],
        ];
    }

    public function registerNavigation()
    {
        return [
            'page' => [
                'label' => 'Page',
                'url' => Backend::url('ecotrip/page/homepage'),
                'icon' => 'icon-file-text-o',
                'permissions' => ['ecotrip.page.manage_homepage'],
                'order' => 500,
                'sideMenu' => [
                    'homepage' => [
                        'label' => 'Trang chủ',
                        'icon' => 'icon-home',
                        'url' => Backend::url('ecotrip/page/homepage'),
                        'permissions' => ['ecotrip.page.manage_homepage'],
                    ],
                ],
            ],
        ];
    }
}