<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangePrescription extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('prescriptions', 'ndc')) {
            Schema::table('prescriptions', function (Blueprint $table) {
                $table->string('ndc')->nullable()
                    ->after('doctor_npi');
            });
        }

        if (!Schema::hasColumn('prescriptions', 'available_to_refill')) {
            Schema::table('prescriptions', function (Blueprint $table) {
                $table->boolean('available_to_refill')->nullable()
                    ->after('ndc');
            });
        }

        if (!Schema::hasColumn('prescriptions', 'days_supply')) {
            Schema::table('prescriptions', function (Blueprint $table) {
                $table->integer('days_supply')->nullable()
                    ->after('available_to_refill');
            });
        }

        if (Schema::hasColumn('prescriptions', 'doctor_id')) {
            Schema::table('prescriptions', function($table) {
                $table->dropColumn('doctor_id');
            });
        }

        if (Schema::hasColumn('prescriptions', 'product_id')) {
            Schema::table('prescriptions', function($table) {
                $table->dropColumn('product_id');
            });
        }

        if (!Schema::hasColumn('orders', 'tenant_id')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->uuid('tenant_id')->nullable()
                    ->after('billing_address_id');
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
        if (Schema::hasColumn('prescriptions', 'ndc')) {
            Schema::table('prescriptions', function($table) {
                $table->dropColumn('ndc');
            });
        }

        if (Schema::hasColumn('prescriptions', 'available_to_refill')) {
            Schema::table('prescriptions', function($table) {
                $table->dropColumn('available_to_refill');
            });
        }

        if (Schema::hasColumn('prescriptions', 'days_supply')) {
            Schema::table('prescriptions', function($table) {
                $table->dropColumn('days_supply');
            });
        }

        if (!Schema::hasColumn('prescriptions', 'doctor_id')) {
            Schema::table('prescriptions', function (Blueprint $table) {
                $table->integer('doctor_id')->nullable()
                    ->after('available_to_refill');
            });
        }

        if (!Schema::hasColumn('prescriptions', 'product_id')) {
            Schema::table('prescriptions', function (Blueprint $table) {
                $table->uuid('product_id')->nullable()
                    ->after('doctor_id');
            });
        }

        if (Schema::hasColumn('orders', 'medvantx_shipping_id')) {
            Schema::table('orders', function($table) {
                $table->dropColumn('medvantx_shipping_id');
            });
        }
    }
}
