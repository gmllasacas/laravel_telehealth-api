<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PrescriptionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('prescriptions')) {
            Schema::create('prescriptions', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('patient_id')->nullable();
                $table->uuid('product_id')->nullable();
                $table->integer('quantity_written')->nullable();
                $table->integer('quantity_remaining')->nullable();
                $table->integer('doctor_id')->nullable();
                $table->string('dose')->nullable();
                $table->string('instructions')->nullable();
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
        Schema::dropIfExists('prescriptions');
    }
}
