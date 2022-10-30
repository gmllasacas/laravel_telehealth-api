<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class OrderMedvantxId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('orders', 'medvantx_id')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->string('medvantx_id')->nullable()
                    ->after('pharmacy_phone');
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
        if (Schema::hasColumn('orders', 'medvantx_id')) {
            Schema::table('orders', function($table) {
                $table->dropColumn('medvantx_id');
            });
        }
    }
}
