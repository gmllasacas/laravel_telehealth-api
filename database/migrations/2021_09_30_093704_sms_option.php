<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class SmsOption extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('patient_communication_preferences', 'sms_notifications')) {
            Schema::table('patient_communication_preferences', function (Blueprint $table) {
                $table->boolean('sms_notifications')->default(0)
                    ->after('email_prescription_renewals');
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
        if (Schema::hasColumn('patient_communication_preferences', 'sms_notifications')) {
            Schema::table('patient_communication_preferences', function($table) {
                $table->dropColumn('sms_notifications');
            });
        }
    }
}
