<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PatientMedicalConditionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
		if (!Schema::hasTable('patient_medicalcondition_lookup')) {
			Schema::create('patient_medicalcondition_lookup', function (Blueprint $table) {
				$table->uuid('patient_id');
				$table->uuid('medical_condition_id');
				$table->primary(array('patient_id', 'medical_condition_id'), 'patient_medical_condition_key');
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
		Schema::dropIfExists('patient_medicalcondition_lookup');
    }
}
