<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveRedundantFields extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasColumn('tenants', 'store_id')) {
            Schema::table('tenants', function($table) {
                $table->dropColumn('store_id');
            });
        }

        if (Schema::hasColumn('sites', 'grx_pat_type_id')) {
            Schema::table('sites', function($table) {
                $table->dropColumn('grx_pat_type_id');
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
        if (!Schema::hasColumn('tenants', 'store_id')) {
            Schema::table('tenants', function (Blueprint $table) {
                $table->uuid('store_id')->nullable()
                    ->after('name');
            });
        }

        if (!Schema::hasColumn('sites', 'grx_pat_type_id')) {
            Schema::table('sites', function (Blueprint $table) {
                $table->integer('grx_pat_type_id')->nullable()
                    ->after('enabled');
            });
        }
    }
}
