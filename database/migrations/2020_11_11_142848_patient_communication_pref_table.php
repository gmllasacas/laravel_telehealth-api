<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PatientCommunicationPrefTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
		if (!Schema::hasTable('patient_communication_preferences')) {
			Schema::create('patient_communication_preferences', function (Blueprint $table) {
				$table->uuid('id')->primary();
				$table->boolean('email_order_status_updates')->default(1);
				$table->boolean('email_prescription_available')->default(1);
				$table->boolean('email_prescription_renewals')->default(1);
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
		Schema::dropIfExists('patient_communication_preferences');
    }
}
