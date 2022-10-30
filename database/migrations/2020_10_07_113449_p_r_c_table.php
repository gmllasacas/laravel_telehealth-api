<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PRCTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
		if (!Schema::hasTable('prcs')) {
			Schema::create('prcs', function (Blueprint $table) {
				$table->id();
				$table->string('site_id')->nullable();
				$table->string('prc_media_uri')->nullable();
				$table->string('requested_by')->nullable();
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
		Schema::dropIfExists('prcs');
    }
}
