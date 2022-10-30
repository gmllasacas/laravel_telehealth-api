<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class InventoryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
		if (!Schema::hasTable('inventories')) {
			Schema::create('inventories', function (Blueprint $table) {
				$table->id();
				$table->string('partner_id');
				$table->string('product_id');
				$table->integer('quantity')->default(0);
				$table->float('weight')->default(0);
				$table->string('box_size')->nullable();
				$table->integer('max_per_box')->default(1);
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
		Schema::dropIfExists('inventories');
    }
}
