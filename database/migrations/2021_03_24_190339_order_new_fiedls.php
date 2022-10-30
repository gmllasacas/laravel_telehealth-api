<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class OrderNewFiedls extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
		if (!Schema::hasColumn('orders', 'easyship_shipment_id')) {
			Schema::table('orders', function (Blueprint $table) {
				$table->string('easyship_shipment_id')->nullable()
					->after('status');
			});
		}

		if (!Schema::hasColumn('orders', 'tracking_number')) {
			Schema::table('orders', function (Blueprint $table) {
				$table->string('tracking_number')->nullable()
					->after('easyship_shipment_id');
			});
		}

		if (!Schema::hasColumn('orders', 'min_delivery_time')) {
			Schema::table('orders', function (Blueprint $table) {
				$table->integer('min_delivery_time')->nullable()
					->after('tracking_number');
			});
		}

		if (!Schema::hasColumn('orders', 'max_delivery_time')) {
			Schema::table('orders', function (Blueprint $table) {
				$table->integer('max_delivery_time')->nullable()
					->after('min_delivery_time');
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
		if (Schema::hasColumn('orders', 'easyship_shipment_id')) {
			Schema::table('orders', function($table) {
				$table->dropColumn('easyship_shipment_id');
			});
		}

		if (Schema::hasColumn('orders', 'tracking_number')) {
			Schema::table('orders', function($table) {
				$table->dropColumn('tracking_number');
			});
		}

		if (Schema::hasColumn('orders', 'min_delivery_time')) {
			Schema::table('orders', function($table) {
				$table->dropColumn('min_delivery_time');
			});
		}

		if (Schema::hasColumn('orders', 'max_delivery_time')) {
			Schema::table('orders', function($table) {
				$table->dropColumn('max_delivery_time');
			});
		}
    }
}
