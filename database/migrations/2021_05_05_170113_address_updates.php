<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddressUpdates extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('addresses', 'first_name')) {
            Schema::table('addresses', function (Blueprint $table) {
                $table->string('first_name')->nullable()
                    ->after('user_id');
            });
        }

        if (!Schema::hasColumn('addresses', 'last_name')) {
            Schema::table('addresses', function (Blueprint $table) {
                $table->string('last_name')->nullable()
                    ->after('first_name');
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
        if (Schema::hasColumn('addresses', 'first_name')) {
            Schema::table('addresses', function($table) {
                $table->dropColumn('first_name');
            });
        }

        if (Schema::hasColumn('addresses', 'last_name')) {
            Schema::table('addresses', function($table) {
                $table->dropColumn('last_name');
            });
        }
    }
}
