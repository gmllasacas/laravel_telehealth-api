<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PatientAllergyTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
		if (!Schema::hasTable('patient_allergy_lookup')) {
			Schema::create('patient_allergy_lookup', function (Blueprint $table) {
				$table->uuid('patient_id');
				$table->uuid('allergy_id');
				$table->primary(array('patient_id', 'allergy_id'), 'patient_allergy_key');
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
		Schema::dropIfExists('patient_allergy_lookup');
    }
}
