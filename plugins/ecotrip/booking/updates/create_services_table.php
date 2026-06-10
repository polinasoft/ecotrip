<?php namespace Ecotrip\Booking\Updates;

use Schema;
use Winter\Storm\Database\Updates\Migration;

class CreateServicesTable extends Migration
{
    public function up()
    {
        Schema::create('ecotrip_booking_services', function ($table) {
            $table->engine = 'InnoDB';
            $table->increments('id');

            $table->string('service_type', 50);
            $table->string('name');
            $table->string('slug')->nullable()->index();
            $table->string('status', 20)->default('published')->index();
            $table->boolean('is_featured')->default(false)->index();

            $table->text('short_description')->nullable();
            $table->mediumText('description')->nullable();

            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->string('district')->nullable();
            $table->decimal('lat', 10, 7)->nullable();
            $table->decimal('lng', 10, 7)->nullable();

            $table->decimal('rating_avg', 4, 2)->nullable();
            $table->integer('rating_count')->default(0);

            $table->text('tags')->nullable();
            $table->longText('amenities')->nullable();

            $table->decimal('base_price', 12, 2)->nullable();
            $table->decimal('sale_price', 12, 2)->nullable();
            $table->string('price_type', 30)->nullable();
            $table->string('currency', 10)->nullable();
            $table->integer('min_quantity')->nullable();
            $table->integer('max_quantity')->nullable();
            $table->integer('cutoff_hours')->nullable();

            $table->string('deposit_type', 20)->default('none');
            $table->decimal('deposit_value', 12, 2)->nullable();
            $table->text('cancellation_policy')->nullable();
            $table->text('blackout_dates')->nullable();

            $table->time('checkin_from')->nullable();
            $table->time('checkin_to')->nullable();
            $table->time('checkout_time')->nullable();
            $table->integer('max_adults')->nullable();
            $table->integer('max_children')->nullable();

            $table->string('apartment_type')->nullable();
            $table->integer('size_m2')->nullable();
            $table->integer('bedrooms')->nullable();
            $table->integer('bathrooms')->nullable();
            $table->longText('beds')->nullable();
            $table->longText('house_rules')->nullable();
            $table->decimal('damage_deposit', 12, 2)->nullable();
            $table->boolean('self_checkin')->nullable();

            $table->string('hotel_name')->nullable();
            $table->string('room_class')->nullable();
            $table->string('bed_type')->nullable();
            $table->string('meal_plan', 20)->nullable();
            $table->boolean('refundable')->nullable();
            $table->decimal('extra_bed_fee', 12, 2)->nullable();
            $table->longText('child_pricing')->nullable();

            $table->integer('duration_minutes')->nullable();
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->longText('pickup_points')->nullable();
            $table->longText('pickup_surcharge')->nullable();
            $table->longText('itinerary')->nullable();
            $table->longText('includes')->nullable();
            $table->longText('excludes')->nullable();
            $table->integer('min_age')->nullable();
            $table->text('health_requirements')->nullable();
            $table->integer('capacity')->nullable();
            $table->decimal('price_adult', 12, 2)->nullable();
            $table->decimal('price_child', 12, 2)->nullable();
            $table->decimal('price_infant', 12, 2)->nullable();

            $table->longText('ticket_types')->nullable();
            $table->date('valid_from')->nullable();
            $table->date('valid_to')->nullable();
            $table->longText('time_slots')->nullable();
            $table->string('validity_type', 30)->nullable();
            $table->time('last_entry_time')->nullable();
            $table->string('delivery_method', 30)->nullable();
            $table->text('redemption_info')->nullable();
            $table->integer('quota')->nullable();

            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('ecotrip_booking_services');
    }
}

