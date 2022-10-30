<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class OrderDoctorNPI extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('orders', 'doctor_npi')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->string('doctor_npi')->nullable()
                    ->after('rx_type');
            });
        }

        if (Schema::hasColumn('orders', 'doctor_id')) {
            Schema::table('orders', function($table) {
                $table->dropColumn('doctor_id');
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
        if (Schema::hasColumn('orders', 'doctor_npi')) {
            Schema::table('orders', function($table) {
                $table->dropColumn('doctor_npi');
            });
        }

        if (!Schema::hasColumn('orders', 'doctor_id')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->integer('doctor_id')->nullable()
                    ->after('rx_type');
            });
        }
    }
}
