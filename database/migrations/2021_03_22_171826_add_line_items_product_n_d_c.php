<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLineItemsProductNDC extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
		if (!Schema::hasColumn('order_line_items', 'product_ndc')) {
			Schema::table('order_line_items', function (Blueprint $table) {
				$table->string('product_ndc')->nullable()
					->after('product_id');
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
		if (Schema::hasColumn('order_line_items', 'product_ndc')) {
			Schema::table('order_line_items', function($table) {
				$table->dropColumn('product_ndc');
			});
		}
    }
}
