<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PrescriptionFields extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('prescriptions', 'script_number')) {
            Schema::table('prescriptions', function (Blueprint $table) {
                $table->string('script_number')->nullable()
                    ->after('refills');
            });
        }

        if (!Schema::hasColumn('prescriptions', 'date_expires')) {
            Schema::table('prescriptions', function (Blueprint $table) {
                $table->date('date_expires')->nullable()
                    ->after('script_number');
            });
        }

        if (!Schema::hasColumn('prescriptions', 'date_filled')) {
            Schema::table('prescriptions', function (Blueprint $table) {
                $table->date('date_filled')->nullable()
                    ->after('date_expires');
            });
        }

        if (!Schema::hasColumn('prescriptions', 'date_refill_after')) {
            Schema::table('prescriptions', function (Blueprint $table) {
                $table->date('date_refill_after')->nullable()
                    ->after('date_filled');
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
        if (Schema::hasColumn('prescriptions', 'script_number')) {
            Schema::table('prescriptions', function($table) {
                $table->dropColumn('script_number');
            });
        }

        if (Schema::hasColumn('prescriptions', 'date_expires')) {
            Schema::table('prescriptions', function($table) {
                $table->dropColumn('date_expires');
            });
        }

        if (Schema::hasColumn('prescriptions', 'date_filled')) {
            Schema::table('prescriptions', function($table) {
                $table->dropColumn('date_filled');
            });
        }

        if (Schema::hasColumn('prescriptions', 'date_refill_after')) {
            Schema::table('prescriptions', function($table) {
                $table->dropColumn('date_refill_after');
            });
        }
    }
}
