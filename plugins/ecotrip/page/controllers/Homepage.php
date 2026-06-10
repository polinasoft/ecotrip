<?php namespace Ecotrip\Page\Controllers;

use Backend;
use Backend\Classes\Controller;
use BackendMenu;
use Ecotrip\Page\Models\HomepageHero;
use Redirect;

class Homepage extends Controller
{
    public $implement = [
        \Backend\Behaviors\FormController::class,
    ];

    public $formConfig = 'config_form.yaml';

    public $requiredPermissions = ['ecotrip.page.manage_homepage'];

    public function __construct()
    {
        parent::__construct();

        BackendMenu::setContext('Ecotrip.Page', 'page', 'homepage');
        HomepageHero::getSingleton();
    }

    public function index()
    {
        return Redirect::to(Backend::url('ecotrip/page/homepage/update/' . HomepageHero::getSingleton()->id));
    }
}