<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddProductIdToPrescriptions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('prescriptions', 'product_id')) {
            Schema::table('prescriptions', function (Blueprint $table) {
                $table->uuid('product_id')->nullable()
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
        if (Schema::hasColumn('prescriptions', 'product_id')) {
            Schema::table('prescriptions', function ($table) {
                $table->dropColumn('product_id');
            });
        }
    }
}
