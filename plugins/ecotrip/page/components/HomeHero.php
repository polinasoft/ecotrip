<?php namespace Ecotrip\Page\Components;

use Cms\Classes\ComponentBase;
use Ecotrip\Page\Models\HomepageHero;

class HomeHero extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'Homepage Hero',
            'description' => 'Hiển thị hero trang chủ từ plugin Page.',
        ];
    }

    public function onRun()
    {
        $hero = HomepageHero::getSingleton();

        $this->page['hero'] = $hero;
        $this->page['heroImageUrl'] = $hero->hero_image ? $hero->hero_image->getPath() : $hero->image_url;
    }
}