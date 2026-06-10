<?php namespace Ecotrip\Page\Updates;

use Schema;
use Winter\Storm\Database\Updates\Migration;

class CreateHomepageHeroesTable extends Migration
{
    public function up()
    {
        Schema::create('ecotrip_page_homepage_heroes', function ($table) {
            $table->engine = 'InnoDB';
            $table->increments('id');
            $table->string('badge_primary_text')->nullable();
            $table->string('badge_primary_icon')->nullable();
            $table->string('badge_secondary_text')->nullable();
            $table->string('badge_secondary_icon')->nullable();
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->string('primary_button_label')->nullable();
            $table->string('primary_button_url')->nullable();
            $table->string('secondary_button_label')->nullable();
            $table->string('secondary_button_url')->nullable();
            $table->string('stat_one_value')->nullable();
            $table->string('stat_one_label')->nullable();
            $table->string('stat_two_value')->nullable();
            $table->string('stat_two_label')->nullable();
            $table->string('stat_three_value')->nullable();
            $table->string('stat_three_label')->nullable();
            $table->text('image_url')->nullable();
            $table->string('image_alt')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('ecotrip_page_homepage_heroes');
    }
}