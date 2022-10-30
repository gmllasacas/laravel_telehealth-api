<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PatientZip extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('patients', 'zip_code')) {
            Schema::table('patients', function (Blueprint $table) {
                $table->string('zip_code')->nullable()
                    ->after('date_of_birth');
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
        if (Schema::hasColumn('patients', 'zip_code')) {
            Schema::table('patients', function($table) {
                $table->dropColumn('zip_code');
            });
        }
    }
}
