<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ActivePrescription extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('prescriptions', 'active')) {
            Schema::table('prescriptions', function (Blueprint $table) {
                $table->boolean('active')->default(1)
                    ->after('id');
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
        if (Schema::hasColumn('prescriptions', 'active')) {
            Schema::table('prescriptions', function($table) {
                $table->dropColumn('active');
            });
        }
    }
}
