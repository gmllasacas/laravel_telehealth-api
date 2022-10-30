<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class OrdersAndPrescriptionUpdates extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('orders', 'medvantx_shipping_id')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->string('medvantx_shipping_id')->nullable()
                    ->after('medvantx_id');
            });
        }

        if (!Schema::hasColumn('prescriptions', 'doctor_npi')) {
            Schema::table('prescriptions', function (Blueprint $table) {
                $table->string('doctor_npi')->nullable()
                    ->after('date_refill_after');
            });
        }

        if (!Schema::hasColumn('prescriptions', 'medvantx_id')) {
            Schema::table('prescriptions', function (Blueprint $table) {
                $table->string('medvantx_id')->nullable()
                    ->after('doctor_npi');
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
        if (Schema::hasColumn('orders', 'medvantx_shipping_id')) {
            Schema::table('orders', function($table) {
                $table->dropColumn('medvantx_shipping_id');
            });
        }

        if (Schema::hasColumn('prescriptions', 'doctor_npi')) {
            Schema::table('prescriptions', function($table) {
                $table->dropColumn('doctor_npi');
            });
        }

        if (Schema::hasColumn('prescriptions', 'medvantx_id')) {
            Schema::table('prescriptions', function($table) {
                $table->dropColumn('medvantx_id');
            });
        }
    }
}
