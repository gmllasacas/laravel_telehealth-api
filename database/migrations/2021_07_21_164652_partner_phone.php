<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PartnerPhone extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('partners', 'phone')) {
            Schema::table('partners', function (Blueprint $table) {
                $table->string('phone')->nullable()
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
        if (Schema::hasColumn('partners', 'phone')) {
            Schema::table('partners', function($table) {
                $table->dropColumn('phone');
            });
        }
    }
}
