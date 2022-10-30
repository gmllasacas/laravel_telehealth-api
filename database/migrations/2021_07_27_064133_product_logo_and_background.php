<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ProductLogoAndBackground extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('products', 'logo')) {
            Schema::table('products', function (Blueprint $table) {
                $table->string('logo')->nullable()
                    ->after('checkout_url');
            });
        }

        if (!Schema::hasColumn('products', 'background_photo')) {
            Schema::table('products', function (Blueprint $table) {
                $table->string('background_photo')->nullable()
                    ->after('logo');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasColumn('products', 'logo')) {
            Schema::table('products', function($table) {
                $table->dropColumn('logo');
            });
        }

        if (Schema::hasColumn('products', 'background_photo')) {
            Schema::table('products', function($table) {
                $table->dropColumn('background_photo');
            });
        }
    }
}
