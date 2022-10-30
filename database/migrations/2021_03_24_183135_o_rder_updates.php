<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ORderUpdates extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
		if (!Schema::hasColumn('orders', 'email')) {
			Schema::table('orders', function (Blueprint $table) {
				$table->string('email')->nullable()
					->after('user_id');
			});
		}

		if (!Schema::hasColumn('orders', 'first_name')) {
			Schema::table('orders', function (Blueprint $table) {
				$table->string('first_name')->nullable()
					->after('email');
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
		if (Schema::hasColumn('orders', 'email')) {
			Schema::table('orders', function($table) {
				$table->dropColumn('email');
			});
		}

		if (Schema::hasColumn('orders', 'first_name')) {
			Schema::table('orders', function($table) {
				$table->dropColumn('first_name');
			});
		}
    }
}
