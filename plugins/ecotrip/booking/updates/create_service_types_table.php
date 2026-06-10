<?php namespace Ecotrip\Booking\Updates;

use Db;
use Schema;
use Winter\Storm\Database\Updates\Migration;

class CreateServiceTypesTable extends Migration
{
    public function up()
    {
        Schema::create('ecotrip_booking_service_types', function ($table) {
            $table->engine = 'InnoDB';
            $table->increments('id');
            $table->string('code', 50)->unique();
            $table->string('name');
            $table->timestamps();
        });

        foreach ($this->getDefaultTypes() as $type) {
            $exists = Db::table('ecotrip_booking_service_types')->where('code', $type['code'])->exists();

            if ($exists) {
                continue;
            }

            Db::table('ecotrip_booking_service_types')->insert([
                'code' => $type['code'],
                'name' => $type['name'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down()
    {
        Schema::dropIfExists('ecotrip_booking_service_types');
    }

    protected function getDefaultTypes()
    {
        return [
            ['code' => 'apartment', 'name' => 'Căn hộ du lịch'],
            ['code' => 'hotel_room', 'name' => 'Phòng khách sạn / resort'],
            ['code' => 'tour', 'name' => 'Tour 3 đảo'],
            ['code' => 'ticket', 'name' => 'Vé tham quan'],
        ];
    }
}

