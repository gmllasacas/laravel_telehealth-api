<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class InventoriesUpdate extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
		if (!Schema::hasColumn('inventories', 'description')) {
			Schema::table('inventories', function (Blueprint $table) {
				$table->string('description')
					->default('')
					->after('product_id');
			});
		}

		if (!Schema::hasColumn('inventories', 'length')) {
			Schema::table('inventories', function (Blueprint $table) {
				$table->float('length')
					->default(0)
					->after('max_per_box');
			});
		}

		if (!Schema::hasColumn('inventories', 'width')) {
			Schema::table('inventories', function (Blueprint $table) {
				$table->float('width')
					->default(0)
					->after('length');
			});
		}

		if (!Schema::hasColumn('inventories', 'height')) {
			Schema::table('inventories', function (Blueprint $table) {
				$table->float('height')
					->default(0)
					->after('width');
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
		if (Schema::hasColumn('inventories', 'description')) {
			Schema::table('inventories', function($table) {
				$table->dropColumn('description');
			});
		}

		if (Schema::hasColumn('inventories', 'length')) {
			Schema::table('inventories', function($table) {
				$table->dropColumn('length');
			});
		}

		if (Schema::hasColumn('inventories', 'width')) {
			Schema::table('inventories', function($table) {
				$table->dropColumn('width');
			});
		}

		if (Schema::hasColumn('inventories', 'height')) {
			Schema::table('inventories', function($table) {
				$table->dropColumn('height');
			});
		}
    }
}
