<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class SiteStylesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
		if (!Schema::hasTable('site_styles')) {
			Schema::create('site_styles', function (Blueprint $table) {
				$table->uuid('id')->primary();
				$table->string('logo_url')->nullable();
				$table->string('favico_url')->nullable();
				$table->string('brand_hex')->nullable();
				$table->string('button_text_hex')->nullable();
				$table->string('headline_hex')->nullable();
				$table->string('text_link_hex')->nullable();
				$table->string('text_hex')->nullable();
				$table->string('facebook_link')->nullable();
				$table->string('instagram_link')->nullable();
				$table->string('youtube_link')->nullable();
				$table->string('twitter_link')->nullable();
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
		Schema::dropIfExists('site_styles');
    }
}
