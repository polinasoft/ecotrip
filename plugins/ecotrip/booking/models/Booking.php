<?php namespace Ecotrip\Booking\Models;

use Model;
use Illuminate\Support\Str;

class Booking extends Model
{
    use \Winter\Storm\Database\Traits\Validation;

    public $table = 'ecotrip_booking_bookings';

    protected $guarded = [];

    public $rules = [
        'service_id' => 'required',
        'customer_name' => 'required',
    ];

    public $belongsTo = [
        'service' => [Service::class, 'key' => 'service_id'],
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

    public function beforeSave()
    {
        if ($this->service && !$this->service_type) {
            $this->service_type = $this->service->service_type;
        }

        if (!$this->confirmation_code) {
            $this->confirmation_code = strtoupper(Str::random(10));
        }
    }

    public function getStatusOptions()
    {
        return [
            'pending' => 'Chờ xác nhận',
            'confirmed' => 'Đã xác nhận',
            'cancelled' => 'Đã huỷ',
            'completed' => 'Hoàn tất',
            'no_show' => 'No-show',
        ];
    }

    public function getPaymentStatusOptions()
    {
        return [
            'pending' => 'Chưa thanh toán',
            'paid' => 'Đã thanh toán',
            'failed' => 'Thanh toán lỗi',
            'refunded' => 'Đã hoàn tiền',
        ];
    }

    public function getPaymentMethodOptions()
    {
        return [
            'cash' => 'Tiền mặt',
            'bank_transfer' => 'Chuyển khoản',
            'online' => 'Online',
        ];
    }
}
