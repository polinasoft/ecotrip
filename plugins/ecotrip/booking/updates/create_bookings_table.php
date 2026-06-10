<?php namespace Ecotrip\Booking\Updates;

use Schema;
use Winter\Storm\Database\Updates\Migration;

class CreateBookingsTable extends Migration
{
    public function up()
    {
        Schema::create('ecotrip_booking_bookings', function ($table) {
            $table->engine = 'InnoDB';
            $table->increments('id');

            $table->integer('service_id')->unsigned()->nullable()->index();
            $table->string('service_type', 50)->nullable()->index();

            $table->string('customer_name')->nullable();
            $table->string('customer_phone')->nullable();
            $table->string('customer_email')->nullable();
            $table->string('customer_nationality')->nullable();
            $table->string('customer_language')->nullable();
            $table->text('notes')->nullable();
            $table->text('internal_notes')->nullable();

            $table->string('status', 20)->default('pending')->index();
            $table->string('payment_status', 20)->default('pending')->index();
            $table->string('payment_method', 30)->nullable();
            $table->string('transaction_id')->nullable();

            $table->date('checkin_date')->nullable();
            $table->date('checkout_date')->nullable();
            $table->integer('nights')->nullable();
            $table->integer('adults')->nullable();
            $table->integer('children')->nullable();

            $table->date('use_date')->nullable();
            $table->string('slot')->nullable();
            $table->integer('quantity')->default(1);
            $table->string('pickup_point')->nullable();

            $table->decimal('subtotal', 12, 2)->nullable();
            $table->decimal('fees', 12, 2)->nullable();
            $table->decimal('tax', 12, 2)->nullable();
            $table->decimal('discount', 12, 2)->nullable();
            $table->decimal('total', 12, 2)->nullable();
            $table->decimal('deposit', 12, 2)->nullable();
            $table->decimal('balance', 12, 2)->nullable();

            $table->string('confirmation_code')->nullable()->index();
            $table->string('voucher_code')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('ecotrip_booking_bookings');
    }
}

