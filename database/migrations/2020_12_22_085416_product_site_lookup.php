<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ProductSiteLookup extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
		if (!Schema::hasTable('site_product_mapping')) {
			Schema::create('site_product_mapping', function (Blueprint $table) {
				$table->id();
				$table->uuid('product_id');
				$table->uuid('site_id');
				$table->string('days_supplies')->nullable();
				$table->integer('sort_index')->nullable();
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
		Schema::dropIfExists('site_product_mapping');
    }
}
