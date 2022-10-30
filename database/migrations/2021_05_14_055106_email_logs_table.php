<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class EmailLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('email_event_logs')) {
            Schema::create('email_event_logs', function (Blueprint $table) {
                $table->id();
                $table->string('message_id')->nullable();
                $table->string('to')->nullable();
                $table->string('from')->nullable();
                $table->string('subject')->nullable();
                $table->string('event')->nullable();
                $table->dateTime('event_date')->nullable();
                $table->text('payload')->nullable();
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
        Schema::dropIfExists('email_event_logs');
    }
}
