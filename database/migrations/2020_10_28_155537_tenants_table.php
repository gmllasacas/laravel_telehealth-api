<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class TenantsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
		if (!Schema::hasTable('tenants')) {
			Schema::create('tenants', function (Blueprint $table) {
				$table->uuid('id')->primary();
				$table->boolean('enabled')->default(0);
				$table->string('name')->nullable();
				$table->uuid('store_id')->nullable();
				$table->timestamps();
			});
		}

		if (!Schema::hasTable('stores')) {
			Schema::create('stores', function (Blueprint $table) {
				$table->uuid('id')->primary();
				$table->boolean('enabled')->default(0);
				$table->string('name')->nullable();
				$table->uuid('grx_store_id')->nullable();
				$table->timestamps();
			});
		}

		if (!Schema::hasTable('domain_to_entity_lookup')) {
			Schema::create('domain_to_entity_lookup', function (Blueprint $table) {
				$table->id();
				$table->string('domain')->index();
				$table->uuid('site_id')->nullable();
				$table->uuid('tenant_id')->nullable();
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
		Schema::dropIfExists('tenants');

		Schema::dropIfExists('stores');

		Schema::dropIfExists('domain_to_entity_lookup');
    }
}
