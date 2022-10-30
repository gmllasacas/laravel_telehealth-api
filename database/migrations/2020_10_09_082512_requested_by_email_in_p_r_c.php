<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RequestedByEmailInPRC extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
		if (!Schema::hasColumn('prcs', 'requested_by_email')) {
			Schema::table('prcs', function (Blueprint $table) {
				$table->string('requested_by_email')
					->nullable()
					->after('prc_media_uri');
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
		Schema::table('prcs', function($table) {
			$table->dropColumn('requested_by_email');
		});
    }
}
