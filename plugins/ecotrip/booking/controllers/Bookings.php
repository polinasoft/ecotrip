<?php namespace Ecotrip\Booking\Controllers;

use BackendMenu;
use Backend\Classes\Controller;
use Ecotrip\Booking\Models\Booking;
use Flash;

class Bookings extends Controller
{
    public $implement = [
        \Backend\Behaviors\FormController::class,
        \Backend\Behaviors\ListController::class,
    ];

    public $formConfig = 'config_form.yaml';
    public $listConfig = 'config_list.yaml';

    public $requiredPermissions = ['ecotrip.booking.manage_bookings'];

    public function __construct()
    {
        parent::__construct();
        BackendMenu::setContext('Ecotrip.Booking', 'booking', 'bookings');
    }

    public function index_onDelete()
    {
        $checkedIds = post('checked', []);

        if (!is_array($checkedIds) || !count($checkedIds)) {
            return $this->listRefresh();
        }

        Booking::whereIn('id', $checkedIds)->delete();
        Flash::success('Đã xoá các bản ghi được chọn.');

        return $this->listRefresh();
    }
}

