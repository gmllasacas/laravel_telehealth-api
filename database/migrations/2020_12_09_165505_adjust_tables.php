<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AdjustTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
		if (!Schema::hasColumn('drugs', 'linked_site_id')) {
			Schema::table('drugs', function (Blueprint $table) {
				$table->uuid('linked_site_id')
					->index()
					->nullable()
					->after('labeler_name');
			});
		}

		if (!Schema::hasColumn('drugs', 'pack_size_s')) {
			Schema::table('drugs', function (Blueprint $table) {
				$table->string('pack_size_s')
					->nullable()
					->after('pack_size');
			});
		}

		if (!Schema::hasColumn('drugs', 'prescriber_information')) {
			Schema::table('drugs', function (Blueprint $table) {
				$table->text('prescriber_information')
					->nullable()
					->after('route');
			});
		}

		if (!Schema::hasColumn('drugs', 'terms_and_conditions')) {
			Schema::table('drugs', function (Blueprint $table) {
				$table->text('terms_and_conditions')
					->nullable()
					->after('type');
			});
		}

		if (!Schema::hasColumn('patients', 'group_id')) {
			Schema::table('patients', function (Blueprint $table) {
				$table->integer('group_id')
					->nullable()
					->after('gender');
			});
		}

		if (!Schema::hasColumn('patients', 'patient_pointer')) {
			Schema::table('patients', function (Blueprint $table) {
				$table->integer('patient_pointer')
					->nullable()
					->after('group_id');
			});
		}

		if (!Schema::hasColumn('patients', 'store_id')) {
			Schema::table('patients', function (Blueprint $table) {
				$table->integer('store_id')
					->nullable()
					->after('patient_pointer');
			});
		}

		if (!Schema::hasColumn('sites', 'terms_and_conditions')) {
			Schema::table('sites', function (Blueprint $table) {
				$table->text('terms_and_conditions')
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
		if (Schema::hasColumn('drugs', 'linked_site_id')) {
			Schema::table('drugs', function($table) {
				$table->dropColumn('linked_site_id');
			});
		}

		if (Schema::hasColumn('drugs', 'pack_size_s')) {
			Schema::table('drugs', function($table) {
				$table->dropColumn('pack_size_s');
			});
		}

		if (Schema::hasColumn('drugs', 'prescriber_information')) {
			Schema::table('drugs', function($table) {
				$table->dropColumn('prescriber_information');
			});
		}

		if (Schema::hasColumn('drugs', 'terms_and_conditions')) {
			Schema::table('drugs', function($table) {
				$table->dropColumn('terms_and_conditions');
			});
		}

		if (Schema::hasColumn('patients', 'group_id')) {
			Schema::table('patients', function($table) {
				$table->dropColumn('group_id');
			});
		}

		if (Schema::hasColumn('patients', 'patient_pointer')) {
			Schema::table('patients', function($table) {
				$table->dropColumn('patient_pointer');
			});
		}

		if (Schema::hasColumn('patients', 'store_id')) {
			Schema::table('patients', function($table) {
				$table->dropColumn('store_id');
			});
		}

		if (Schema::hasColumn('sites', 'terms_and_conditions')) {
			Schema::table('sites', function($table) {
				$table->dropColumn('terms_and_conditions');
			});
		}
    }
}
