<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ProductsNewField extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('products', 'medication_type')) {
            Schema::table('products', function (Blueprint $table) {
                $table->string('medication_type')->nullable()
                    ->after('type');
            });
        }

        if (!Schema::hasColumn('products', 'checkout_url')) {
            Schema::table('products', function (Blueprint $table) {
                $table->string('checkout_url')->nullable()
                    ->after('medication_type');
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
        if (Schema::hasColumn('products', 'checkout_url')) {
            Schema::table('products', function($table) {
                $table->dropColumn('checkout_url');
            });
        }

        if (Schema::hasColumn('products', 'medication_type')) {
            Schema::table('products', function($table) {
                $table->dropColumn('medication_type');
            });
        }
    }
}
