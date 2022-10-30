<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PatientMedvantxId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('patients', 'medvantx_id')) {
            Schema::table('patients', function (Blueprint $table) {
                $table->string('medvantx_id')->nullable()
                    ->after('store_id');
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
        if (Schema::hasColumn('patients', 'medvantx_id')) {
            Schema::table('patients', function($table) {
                $table->dropColumn('medvantx_id');
            });
        }
    }
}
