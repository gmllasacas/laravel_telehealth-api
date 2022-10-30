<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
		if (!Schema::hasTable('products')) {
			Schema::create('products', function (Blueprint $table) {
				$table->uuid('id')->primary();
				$table->uuid('tenant_id')->index();
				$table->string('name')->nullable();
				$table->string('display_name')->nullable();
				$table->string('labeler_name')->nullable();
				$table->string('description')->nullable();
				$table->string('custom_pack_size')->nullable();
				$table->string('custom_strength')->nullable();
				$table->text('days_supply_info')->nullable();
				$table->text('drug_ids')->nullable();
				$table->text('instructions')->nullable();
				$table->string('last_updated_by_tenant')->nullable();
				$table->dateTime('last_updated_by_tenant_at')->nullable();
				$table->text('prescription_information')->nullable();
				$table->decimal('price')->nullable();
				$table->text('shipping_method_ids')->nullable();
				$table->string('type')->nullable();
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
		Schema::dropIfExists('products');
    }
}
