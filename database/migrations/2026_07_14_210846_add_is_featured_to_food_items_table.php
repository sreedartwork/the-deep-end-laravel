<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsFeaturedToFoodItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * Adds a featured flag to menu items so the
     * restaurant can highlight Chef Selections.
     */
    public function up()
    {
        Schema::table('food_items', function (Blueprint $table) {

            $table->boolean('is_featured')
                  ->default(false)
                  ->after('price');

        });
    }

    /**
     * Reverse the migrations.
     *
     * Removes the featured flag.
     */
    public function down()
    {
        Schema::table('food_items', function (Blueprint $table) {

            $table->dropColumn('is_featured');

        });
    }
}