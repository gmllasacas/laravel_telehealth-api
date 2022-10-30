<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PhoneToAddress extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('addresses', 'phone')) {
            Schema::table('addresses', function (Blueprint $table) {
                $table->string('phone')->nullable()
                    ->after('country');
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
        if (Schema::hasColumn('addresses', 'phone')) {
            Schema::table('addresses', function($table) {
                $table->dropColumn('phone');
            });
        }
    }
}
