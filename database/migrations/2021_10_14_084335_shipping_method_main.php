<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ShippingMethodMain extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('shipping_method', 'main')) {
            Schema::table('shipping_method', function (Blueprint $table) {
                $table->boolean('main')->default(0)
                    ->after('shipping_vendor');
            });

            $shipping = ['1b101c07-e379-4477-b49a-246602f3adaf', '76860b3c-aad2-4dd2-b09b-102b7d79dafe', 'ceece4da-5154-4486-9528-723b0655b37f'];
            foreach ($shipping as $item) {
                \App\Models\ShippingMethod::where('id', $item)
                    ->update(['main' => 1]);
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasColumn('shipping_method', 'main')) {
            Schema::table('shipping_method', function($table) {
                $table->dropColumn('main');
            });
        }
    }
}
