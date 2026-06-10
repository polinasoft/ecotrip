<?php namespace Ecotrip\Booking;

use Backend;
use System\Classes\PluginBase;

class Plugin extends PluginBase
{
    public function pluginDetails()
    {
        return [
            'name' => 'Booking',
            'description' => 'Quản lý dịch vụ booking (căn hộ, phòng khách sạn/resort, tour, vé tham quan) và đơn đặt.',
            'author' => 'Ecotrip',
            'icon' => 'icon-calendar-check-o',
        ];
    }

    public function registerPermissions()
    {
        return [
            'ecotrip.booking.manage_services' => [
                'tab' => 'Booking',
                'label' => 'Quản lý dịch vụ',
            ],
            'ecotrip.booking.manage_bookings' => [
                'tab' => 'Booking',
                'label' => 'Quản lý đơn đặt',
            ],
            'ecotrip.booking.manage_service_types' => [
                'tab' => 'Booking',
                'label' => 'Quản lý loại dịch vụ',
            ],
        ];
    }

    public function registerNavigation()
    {
        return [
            'booking' => [
                'label' => 'Booking',
                'url' => Backend::url('ecotrip/booking/services'),
                'icon' => 'icon-calendar-check-o',
                'permissions' => ['ecotrip.booking.manage_services', 'ecotrip.booking.manage_bookings', 'ecotrip.booking.manage_service_types'],
                'order' => 510,
                'sideMenu' => [
                    'serviceTypes' => [
                        'label' => 'Loại dịch vụ',
                        'icon' => 'icon-tags',
                        'url' => Backend::url('ecotrip/booking/servicetypes'),
                        'permissions' => ['ecotrip.booking.manage_service_types'],
                    ],
                    'services' => [
                        'label' => 'Dịch vụ',
                        'icon' => 'icon-cubes',
                        'url' => Backend::url('ecotrip/booking/services'),
                        'permissions' => ['ecotrip.booking.manage_services'],
                    ],
                    'bookings' => [
                        'label' => 'Đơn đặt',
                        'icon' => 'icon-shopping-cart',
                        'url' => Backend::url('ecotrip/booking/bookings'),
                        'permissions' => ['ecotrip.booking.manage_bookings'],
                    ],
                ],
            ],
        ];
    }
}
