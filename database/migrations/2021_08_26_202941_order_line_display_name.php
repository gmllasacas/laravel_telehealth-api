<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class OrderLineDisplayName extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('order_line_items', 'product_display_name')) {
            Schema::table('order_line_items', function (Blueprint $table) {
                $table->string('product_display_name')->nullable()
                    ->after('product_ndc');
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
        if (Schema::hasColumn('order_line_items', 'product_display_name')) {
            Schema::table('order_line_items', function($table) {
                $table->dropColumn('product_display_name');
            });
        }
    }
}
