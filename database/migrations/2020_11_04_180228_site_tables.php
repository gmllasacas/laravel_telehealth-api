<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class SiteTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
		if (!Schema::hasTable('sites')) {
			Schema::create('sites', function (Blueprint $table) {
				$table->uuid('id')->primary();
				$table->string('domain')->nullable();
				$table->boolean('enabled')->nullable();
				$table->integer('grx_pat_type_id')->nullable();
				$table->string('name')->nullable();
				$table->uuid('tenant_id')->nullable();
				$table->timestamps();
			});
		}

		if (!Schema::hasTable('patient_type_site_lookup')) {
			Schema::create('patient_type_site_lookup', function (Blueprint $table) {
				$table->id();
				$table->uuid('site_id');
			});
		}

		if (!Schema::hasTable('site_drug_lookup')) {
			Schema::create('site_drug_lookup', function (Blueprint $table) {
				$table->uuid('site_id');
				$table->uuid('drug_id');
				$table->primary(array('site_id', 'drug_id'), 'site_drug_key');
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
		Schema::dropIfExists('sites');

		Schema::dropIfExists('patient_type_site_lookup');

		Schema::dropIfExists('site_drug_lookup');
    }
}
