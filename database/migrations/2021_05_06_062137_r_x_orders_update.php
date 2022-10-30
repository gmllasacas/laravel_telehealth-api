<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RXOrdersUpdate extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('orders', 'prescription_id')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->uuid('prescription_id')->nullable()
                    ->after('max_delivery_time');
            });
        }

        if (!Schema::hasColumn('orders', 'refill')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->boolean('refill')->nullable()
                    ->after('prescription_id');
            });
        }

        if (!Schema::hasColumn('orders', 'rx_type')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->string('rx_type')->nullable()
                    ->after('refill');
            });
        }

        if (!Schema::hasColumn('orders', 'doctor_id')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->integer('doctor_id')->nullable()
                    ->after('rx_type');
            });
        }

        if (!Schema::hasColumn('orders', 'pharmacy_name')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->string('pharmacy_name')->nullable()
                    ->after('doctor_id');
            });
        }

        if (!Schema::hasColumn('orders', 'pharmacy_address_1')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->string('pharmacy_address_1')->nullable()
                    ->after('pharmacy_name');
            });
        }

        if (!Schema::hasColumn('orders', 'pharmacy_address_2')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->string('pharmacy_address_2')->nullable()
                    ->after('pharmacy_address_1');
            });
        }

        if (!Schema::hasColumn('orders', 'pharmacy_city')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->string('pharmacy_city')->nullable()
                    ->after('pharmacy_address_2');
            });
        }

        if (!Schema::hasColumn('orders', 'pharmacy_state')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->string('pharmacy_state')->nullable()
                    ->after('pharmacy_city');
            });
        }

        if (!Schema::hasColumn('orders', 'pharmacy_zipcode')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->string('pharmacy_zipcode')->nullable()
                    ->after('pharmacy_state');
            });
        }

        if (!Schema::hasColumn('orders', 'pharmacy_phone')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->string('pharmacy_phone')->nullable()
                    ->after('pharmacy_state');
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
        if (Schema::hasColumn('orders', 'prescription_id')) {
            Schema::table('orders', function($table) {
                $table->dropColumn('prescription_id');
            });
        }

        if (Schema::hasColumn('orders', 'refill')) {
            Schema::table('orders', function($table) {
                $table->dropColumn('refill');
            });
        }

        if (Schema::hasColumn('orders', 'rx_type')) {
            Schema::table('orders', function($table) {
                $table->dropColumn('rx_type');
            });
        }

        if (Schema::hasColumn('orders', 'doctor_id')) {
            Schema::table('orders', function($table) {
                $table->dropColumn('doctor_id');
            });
        }

        if (Schema::hasColumn('orders', 'pharmacy_name')) {
            Schema::table('orders', function($table) {
                $table->dropColumn('pharmacy_name');
            });
        }

        if (Schema::hasColumn('orders', 'pharmacy_address_1')) {
            Schema::table('orders', function($table) {
                $table->dropColumn('pharmacy_address_1');
            });
        }

        if (Schema::hasColumn('orders', 'pharmacy_address_2')) {
            Schema::table('orders', function($table) {
                $table->dropColumn('pharmacy_address_2');
            });
        }

        if (Schema::hasColumn('orders', 'pharmacy_city')) {
            Schema::table('orders', function($table) {
                $table->dropColumn('pharmacy_city');
            });
        }

        if (Schema::hasColumn('orders', 'pharmacy_state')) {
            Schema::table('orders', function($table) {
                $table->dropColumn('pharmacy_state');
            });
        }

        if (Schema::hasColumn('orders', 'pharmacy_zipcode')) {
            Schema::table('orders', function($table) {
                $table->dropColumn('pharmacy_zipcode');
            });
        }

        if (Schema::hasColumn('orders', 'pharmacy_phone')) {
            Schema::table('orders', function($table) {
                $table->dropColumn('pharmacy_phone');
            });
        }
    }
}
