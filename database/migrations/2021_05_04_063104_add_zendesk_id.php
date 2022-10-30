<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddZendeskId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('users', 'zendesk_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('zendesk_id')->nullable()
                    ->after('tenant_id');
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
        if (Schema::hasColumn('users', 'zendesk_id')) {
            Schema::table('users', function($table) {
                $table->dropColumn('zendesk_id');
            });
        }
    }
}
