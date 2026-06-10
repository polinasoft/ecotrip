<?php namespace Ecotrip\Page\Updates;

use Db;
use Schema;
use Winter\Storm\Database\Updates\Migration;

class UpdateHomepageHeroDefaults extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('ecotrip_page_homepage_heroes')) {
            return;
        }

        $now = date('Y-m-d H:i:s');

        $payload = [
            'badge_primary_text' => 'Giá hợp lý nhất Nha Trang',
            'badge_primary_icon' => 'eco',
            'badge_secondary_text' => 'Tư vấn nhanh 24/7',
            'badge_secondary_icon' => 'support_agent',
            'title' => 'EcoTrip – Căn hộ du lịch, khách sạn/resort, tour 3 đảo & vé tham quan',
            'description' => 'Chúng tôi là EcoTrip, đội ngũ địa phương tại Nha Trang chuyên cung cấp căn hộ du lịch, phòng khách sạn/resort, tour 3 đảo và vé tham quan với mức giá hợp lý nhất. Đặt nhanh, xác nhận rõ ràng, hỗ trợ 24/7.',
            'primary_button_label' => 'Xem chỗ ở & tour',
            'primary_button_url' => '#tours',
            'secondary_button_label' => 'Nhận báo giá nhanh',
            'secondary_button_url' => '#contact',
            'stat_one_value' => 'Cam kết',
            'stat_one_label' => 'giá hợp lý nhất',
            'stat_two_value' => 'Local',
            'stat_two_label' => 'đội ngũ Nha Trang',
            'stat_three_value' => '24/7',
            'stat_three_label' => 'hỗ trợ & đặt nhanh',
            'image_alt' => 'Nha Trang – căn hộ du lịch, khách sạn/resort và tour 3 đảo với giá hợp lý',
            'updated_at' => $now,
        ];

        $query = Db::table('ecotrip_page_homepage_heroes');
        $hasAny = $query->count() > 0;

        if ($hasAny) {
            $query->update($payload);
            return;
        }

        Db::table('ecotrip_page_homepage_heroes')->insert($payload + [
            'created_at' => $now,
        ]);
    }

    public function down()
    {
    }
}
