<?php namespace Ecotrip\Booking\Models;

use Model;

class ServiceType extends Model
{
    use \Winter\Storm\Database\Traits\Validation;

    public $table = 'ecotrip_booking_service_types';

    protected $guarded = [];

    public $rules = [
        'code' => 'required',
        'name' => 'required',
    ];

    public $attachOne = [
        'background_image' => \System\Models\File::class,
    ];
}

