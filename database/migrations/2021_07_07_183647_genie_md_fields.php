<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class GenieMdFields extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('products', 'telehealth_enabled')) {
            Schema::table('products', function (Blueprint $table) {
                $table->boolean('telehealth_enabled')->default(0)
                    ->after('checkout_url');
            });
        }

        if (!Schema::hasColumn('products', 'genie_md_assessment_id')) {
            Schema::table('products', function (Blueprint $table) {
                $table->string('genie_md_assessment_id')->nullable()
                    ->after('telehealth_enabled');
            });
        }

        if (!Schema::hasColumn('orders', 'assessment_id')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->string('assessment_id')->nullable()
                    ->after('medvantx_shipping_id');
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
        if (Schema::hasColumn('products', 'telehealth_enabled')) {
            Schema::table('products', function($table) {
                $table->dropColumn('telehealth_enabled');
            });
        }

        if (Schema::hasColumn('products', 'genie_md_assessment_id')) {
            Schema::table('products', function($table) {
                $table->dropColumn('genie_md_assessment_id');
            });
        }

        if (Schema::hasColumn('orders', 'assessment_id')) {
            Schema::table('orders', function($table) {
                $table->dropColumn('assessment_id');
            });
        }
    }
}
