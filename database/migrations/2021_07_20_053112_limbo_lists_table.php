<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class LimboListsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('limbo_list')) {
            Schema::create('limbo_list', function (Blueprint $table) {
                $table->id();
                $table->uuid('medvantx_id')->nullable();
                $table->string('first_name')->nullable();
                $table->string('last_name')->nullable();
                $table->date('date_of_birth')->nullable();
                $table->string('zip_code')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasColumn('prescriptions', 'limbo_id')) {
            Schema::table('prescriptions', function (Blueprint $table) {
                $table->integer('limbo_id')->nullable()
                    ->after('patient_id');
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
        Schema::dropIfExists('limbo_list');

        if (Schema::hasColumn('prescriptions', 'limbo_id')) {
            Schema::table('prescriptions', function ($table) {
                $table->dropColumn('limbo_id');
            });
        }
    }
}
