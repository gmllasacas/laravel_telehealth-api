<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDiscountsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('discounts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->integer('discount_type_id')->nullable();
            $table->date('start_at');
            $table->date('expire_at');
            $table->string('code')->nullable();
            $table->uuid('tenant_id')->nullable();
            $table->uuid('product_id')->nullable();
            $table->string('amount_type')->nullable();
            $table->integer('amount')->nullable();
            $table->integer('usage_cap')->nullable();
            $table->string('status')->nullable()->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('discounts');
    }
}
