<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PrescriptionsUpdate extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('prescriptions', 'refills')) {
            Schema::table('prescriptions', function (Blueprint $table) {
                $table->integer('refills')->default(0)
                    ->after('instructions');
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
        if (Schema::hasColumn('prescriptions', 'refills')) {
            Schema::table('prescriptions', function($table) {
                $table->dropColumn('refills');
            });
        }
    }
}
