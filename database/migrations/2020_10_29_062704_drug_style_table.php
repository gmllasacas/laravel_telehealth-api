<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DrugStyleTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
		if (!Schema::hasTable('drug_styles')) {
			Schema::create('drug_styles', function (Blueprint $table) {
				$table->uuid('id')->primary();
				$table->string('account_created_url')->nullable();
				$table->string('checkout_url')->nullable();
				$table->string('get_started_url')->nullable();
				$table->timestamps();
			});
		}

		if (!Schema::hasTable('drugs')) {
			Schema::create('drugs', function (Blueprint $table) {
				$table->uuid('id')->primary();
				$table->uuid('tenant_id')->index();
				$table->string('active_ingredient')->nullable();
				$table->string('brand_name')->nullable();
				$table->text('description')->nullable();
				$table->text('gcn')->nullable();
				$table->integer('group_id')->nullable();
				$table->string('image_url')->nullable();
				$table->boolean('is_active')->nullable();
				$table->string('labeler_name')->nullable();
				$table->boolean('linked_to_site')->nullable();
				$table->string('name')->nullable();
				$table->text('ndc')->nullable();
				$table->string('pack_form')->nullable();
				$table->integer('pack_size')->nullable();
				$table->decimal('price')->nullable();
				$table->string('quantity')->nullable();
				$table->string('route')->nullable();
				$table->string('strength')->nullable();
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
		Schema::dropIfExists('drug_styles');

		Schema::dropIfExists('drugs');
    }
}
