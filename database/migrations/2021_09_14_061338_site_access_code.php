<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class SiteAccessCode extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('sites', 'access_code')) {
            Schema::table('sites', function (Blueprint $table) {
                $table->string('access_code')->nullable()
                    ->after('terms_and_conditions');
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
        if (Schema::hasColumn('sites', 'access_code')) {
            Schema::table('sites', function($table) {
                $table->dropColumn('access_code');
            });
        }
    }
}
