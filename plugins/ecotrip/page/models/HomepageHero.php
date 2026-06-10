<?php namespace Ecotrip\Page\Models;

use Model;

class HomepageHero extends Model
{
    use \Winter\Storm\Database\Traits\Validation;

    public $table = 'ecotrip_page_homepage_heroes';

    protected $guarded = [];

    public $rules = [
        'title' => 'required',
    ];

    public $attachOne = [
        'hero_image' => \System\Models\File::class,
    ];

    public static function getSingleton()
    {
        $hero = static::first();

        if ($hero) {
            return $hero;
        }

        return static::create(static::getDefaultData());
    }

    public static function getDefaultData()
    {
        return [
            'badge_primary_text' => 'Giá tốt Nha Trang',
            'badge_primary_icon' => 'eco',
            'badge_secondary_text' => 'Hỗ trợ 24/7',
            'badge_secondary_icon' => 'support_agent',
            'title' => 'Ở Nha Trang, bạn muốn ở đâu?',
            'description' => 'Căn hộ du lịch, khách sạn/resort, tour 3 đảo & vé tham quan. Nhắn EcoTrip để nhận gợi ý và báo giá nhanh.',
            'primary_button_label' => 'Xem combo',
            'primary_button_url' => '#tours',
            'secondary_button_label' => 'Nhắn tư vấn',
            'secondary_button_url' => '#contact',
            'stat_one_value' => 'Giá tốt',
            'stat_one_label' => 'combo linh hoạt',
            'stat_two_value' => '3 đảo',
            'stat_two_label' => 'đặt trong 1 phút',
            'stat_three_value' => '24/7',
            'stat_three_label' => 'hỗ trợ nhanh',
            'image_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAbPMlkeSTJRV3BDNDPX5UZlXaZSgi_BP6-mukBWx4NSChQNJSkd7F9PIHx5-ykFv8qecHoaWENddAriIr5ryg8zgJ7OQB9Su_6PkXHvkS6sQ0Eztj-Pi5GClA2yWmhotf5JXtj1SVm0rWcIWL_yANFRT4tr3l-qwy4T_CpfANhJYGBwZgvrkq0Rns5GVP_uJwjuIBvpIFPZmbInx4u8aKeUAAhnHxl0XSTPTdohq8TOgkz43_gc61kBAnuYYhAK1wDO_n23d7rmA',
            'image_alt' => 'EcoTrip Nha Trang – căn hộ du lịch, khách sạn/resort, tour 3 đảo và vé tham quan',
        ];
    }
}
