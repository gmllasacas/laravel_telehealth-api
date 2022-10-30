<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PartnerOnboarding extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('partners', 'onboarding_tour')) {
            Schema::table('partners', function (Blueprint $table) {
                $table->json('onboarding_tour')->nullable()
                    ->after('show_onboarding_step4');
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
        if (Schema::hasColumn('partners', 'onboarding_tour')) {
            Schema::table('partners', function($table) {
                $table->dropColumn('onboarding_tour');
            });
        }
    }
}
