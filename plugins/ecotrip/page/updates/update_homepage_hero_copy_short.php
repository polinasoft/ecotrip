<?php namespace Ecotrip\Page\Updates;

use Db;
use Schema;
use Winter\Storm\Database\Updates\Migration;

class UpdateHomepageHeroCopyShort extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('ecotrip_page_homepage_heroes')) {
            return;
        }

        $now = date('Y-m-d H:i:s');

        $payload = [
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
            'image_alt' => 'EcoTrip Nha Trang – căn hộ du lịch, khách sạn/resort, tour 3 đảo và vé tham quan',
            'updated_at' => $now,
        ];

        Db::table('ecotrip_page_homepage_heroes')->update($payload);
    }

    public function down()
    {
    }
}
