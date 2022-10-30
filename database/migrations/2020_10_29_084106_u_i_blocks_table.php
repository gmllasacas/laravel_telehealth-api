<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UIBlocksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
		if (!Schema::hasTable('ui_blocks')) {
			Schema::create('ui_blocks', function (Blueprint $table) {
				$table->uuid('id')->primary();
				$table->uuid('block_group_id')->index();
				$table->text('attributes');
				$table->integer('order');
				$table->string('status');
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
		Schema::dropIfExists('ui_blocks');
    }
}
