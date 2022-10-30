<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class SiteV2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
		if (!Schema::hasColumn('sites', 'faq_tag')) {
			Schema::table('sites', function (Blueprint $table) {
				$table->string('faq_tag')
					->nullable()
					->after('tenant_id');
			});
		}

		if (!Schema::hasColumn('sites', 'date_published')) {
			Schema::table('sites', function (Blueprint $table) {
				$table->date('date_published')
					->nullable()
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
		if (Schema::hasColumn('sites', 'faq_tag')) {
			Schema::table('sites', function($table) {
				$table->dropColumn('faq_tag');
			});
		}

		if (Schema::hasColumn('sites', 'date_published')) {
			Schema::table('sites', function($table) {
				$table->dropColumn('date_published');
			});
		}
    }
}
