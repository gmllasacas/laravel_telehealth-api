<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ShippingMethodTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
		if (!Schema::hasTable('shipping_method')) {
			Schema::create('shipping_method', function (Blueprint $table) {
				$table->uuid('id')->primary();
				$table->boolean('extra_option')->default(0);
				$table->integer('grx_shipping_id')->nullable();
				$table->decimal('max_cost')->nullable();
				$table->integer('max_days')->nullable();
				$table->decimal('min_cost')->nullable();
				$table->integer('min_days')->nullable();
				$table->string('shipping_vendor')->nullable();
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
		Schema::dropIfExists('shipping_method');
    }
}
