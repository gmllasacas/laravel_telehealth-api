<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class SiteDemo extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('sites', 'demo')) {
            Schema::table('sites', function (Blueprint $table) {
                $table->boolean('demo')->default(0)
                    ->after('access_code');
            });
        }

        if (!Schema::hasColumn('tenants', 'demo')) {
            Schema::table('tenants', function (Blueprint $table) {
                $table->boolean('demo')->default(0)
                    ->after('name');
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
        if (Schema::hasColumn('sites', 'demo')) {
            Schema::table('sites', function($table) {
                $table->dropColumn('demo');
            });
        }

        if (Schema::hasColumn('tenants', 'demo')) {
            Schema::table('tenants', function($table) {
                $table->dropColumn('demo');
            });
        }
    }
}
