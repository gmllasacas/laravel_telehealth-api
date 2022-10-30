<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddGeniemdPasswordToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('users', 'geniemd_password')) {
            Schema::table('users', function (Blueprint $table) {
                $table->text('geniemd_password')->nullable()->after('password');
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
        if (Schema::hasColumn('users', 'geniemd_password')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('geniemd_password');
            });
        }
    }
}
