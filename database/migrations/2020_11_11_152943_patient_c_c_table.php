<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PatientCCTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
		if (!Schema::hasTable('patient_cc')) {
			Schema::create('patient_cc', function (Blueprint $table) {
				$table->uuid('id')->primary();
				$table->uuid('patient_id')->index();
				$table->string('billing_addr')->nullable();
				$table->string('billing_id')->nullable();
				$table->string('billing_zip')->nullable();
				$table->string('cc_expiry_date');
				$table->string('cc_holder_name');
				$table->string('cc_last_four_digit');
				$table->string('cc_type');
				$table->integer('grx_acct_id')->nullable();
				$table->integer('grx_cc_id')->nullable();
				$table->boolean('is_active')->default(1);
				$table->boolean('is_default')->default(0);
				$table->boolean('is_one_time')->default(0);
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
		Schema::dropIfExists('patient_cc');
    }
}
