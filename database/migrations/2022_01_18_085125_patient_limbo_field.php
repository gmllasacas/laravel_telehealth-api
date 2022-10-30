<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PatientLimboField extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('patients', 'is_limbo')) {
            Schema::table('patients', function (Blueprint $table) {
                $table->boolean('is_limbo')->default(0)
                    ->after('medvantx_id');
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
        if (Schema::hasColumn('patients', 'is_limbo')) {
            Schema::table('patients', function($table) {
                $table->dropColumn('is_limbo');
            });
        }
    }
}
