<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class OrderEncounterId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('orders', 'encounter_id')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->string('encounter_id')->nullable()
                    ->after('assessment_id');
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
        if (Schema::hasColumn('orders', 'encounter_id')) {
            Schema::table('orders', function($table) {
                $table->dropColumn('encounter_id');
            });
        }
    }
}
