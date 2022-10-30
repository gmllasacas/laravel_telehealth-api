<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UserDemoField extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('users', 'demo')) {
            Schema::table('users', function (Blueprint $table) {
                $table->boolean('demo')->default(0)
                    ->after('active');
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
        if (Schema::hasColumn('users', 'demo')) {
            Schema::table('users', function($table) {
                $table->dropColumn('demo');
            });
        }
    }
}
