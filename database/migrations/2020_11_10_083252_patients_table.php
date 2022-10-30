<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PatientsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
		if (!Schema::hasTable('patients')) {
			Schema::create('patients', function (Blueprint $table) {
				$table->uuid('id')->primary();
				$table->string('domain')->nullable();
				$table->string('first_name')->nullable();
				$table->string('last_name')->nullable();
				$table->string('email_address')->nullable();
				$table->date('date_of_birth')->nullable();
				$table->string('zip_code')->nullable();
				$table->string('address1')->nullable();
				$table->string('address2')->nullable();
				$table->string('address3')->nullable();
				$table->string('city')->nullable();
				$table->string('state_code')->nullable();
				$table->string('primary_phone')->nullable();
				$table->string('alternate_phone')->nullable();
				$table->string('gender')->nullable();
				$table->timestamps();
			});
		}

		if (!Schema::hasTable('medications')) {
			Schema::create('medications', function (Blueprint $table) {
				$table->uuid('id')->primary();
				$table->uuid('patient_id');
				$table->string('name')->nullable();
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
		Schema::dropIfExists('patients');

		Schema::dropIfExists('medications');
    }
}
