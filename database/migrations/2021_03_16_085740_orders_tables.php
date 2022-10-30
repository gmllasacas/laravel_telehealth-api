<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class OrdersTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
		if (!Schema::hasTable('orders')) {
			Schema::create('orders', function (Blueprint $table) {
				$table->id();
				$table->string('order_number');
				$table->float('order_amount')->nullable();
				$table->float('shipping_amount')->nullable();
				$table->string('user_id')->nullable()->index();
				$table->string('cc_last4')->nullable();
				$table->string('shipping_address_id')->nullable();
				$table->string('billing_address_id')->nullable();
				$table->string('status')->nullable();
				$table->timestamps();
			});
		}

		if (!Schema::hasTable('order_line_items')) {
			Schema::create('order_line_items', function (Blueprint $table) {
				$table->id();
				$table->integer('order_id')->index();
				$table->integer('line_number')->nullable();
				$table->string('product_id')->nullable();
				$table->integer('quantity')->nullable();
				$table->float('price')->nullable();
				$table->timestamps();
			});
		}

		if (!Schema::hasTable('payments')) {
			Schema::create('payments', function (Blueprint $table) {
				$table->id();
				$table->integer('order_id')->index();
				$table->string('cc_last4')->nullable();
				$table->string('cc_type')->nullable();
				$table->string('cc_id')->nullable();
				$table->string('trans_uuid')->nullable();
				$table->string('trans_type')->nullable();
				$table->float('trans_amount')->nullable();
				$table->string('trans_number')->nullable();
				$table->string('trans_status')->nullable();
				$table->string('trans_description')->nullable();
				$table->dateTime('trans_record_date')->nullable();
				$table->timestamps();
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
		Schema::dropIfExists('orders');

		Schema::dropIfExists('order_line_items');

		Schema::dropIfExists('payments');
    }
}
