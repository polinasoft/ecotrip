<?php namespace Ecotrip\Booking\Models;

use Model;

class Service extends Model
{
    use \Winter\Storm\Database\Traits\Validation;
    use \Winter\Storm\Database\Traits\Sluggable;

    public $table = 'ecotrip_booking_services';

    protected $guarded = [];

    public $rules = [
        'name' => 'required',
        'service_type' => 'required',
    ];

    public $slugs = [
        'slug' => 'name',
    ];

    public $jsonable = [
        'tags',
        'amenities',
        'blackout_dates',
        'beds',
        'child_pricing',
        'pickup_points',
        'pickup_surcharge',
        'itinerary',
        'includes',
        'excludes',
        'ticket_types',
        'time_slots',
    ];

    public $attachMany = [
        'gallery' => \System\Models\File::class,
    ];

    public $hasMany = [
        'bookings' => [Booking::class, 'key' => 'service_id'],
    ];

    public function getServiceTypeOptions()
    {
        $defaults = [
            'apartment' => 'Căn hộ du lịch',
            'hotel_room' => 'Phòng khách sạn / resort',
            'tour' => 'Tour 3 đảo',
            'ticket' => 'Vé tham quan',
        ];

        $options = ServiceType::query()
            ->orderBy('id')
            ->pluck('name', 'code')
            ->toArray();

        return $options ?: $defaults;
    }

    public function getStatusOptions()
    {
        return [
            'draft' => 'Nháp',
            'published' => 'Hiển thị',
            'hidden' => 'Ẩn',
            'soldout' => 'Hết chỗ',
        ];
    }

    public function getPriceTypeOptions()
    {
        return [
            'per_night' => 'Theo đêm',
            'per_booking' => 'Theo đơn',
            'per_person' => 'Theo người',
            'per_ticket' => 'Theo vé',
        ];
    }

    public function getDepositTypeOptions()
    {
        return [
            'none' => 'Không',
            'fixed' => 'Cố định',
            'percent' => 'Phần trăm',
        ];
    }

    public function getMealPlanOptions()
    {
        return [
            'RO' => 'Không bao gồm ăn',
            'BB' => 'Ăn sáng',
            'HB' => '2 bữa (sáng + trưa/tối)',
            'FB' => '3 bữa',
        ];
    }

    public function getDeliveryMethodOptions()
    {
        return [
            'qr' => 'QR / e-ticket',
            'counter' => 'Đổi vé tại quầy',
            'email' => 'Gửi qua email',
        ];
    }

    public function getValidityTypeOptions()
    {
        return [
            'single_day' => 'Chỉ ngày đã chọn',
            'date_range' => 'Trong khoảng ngày',
        ];
    }
}
