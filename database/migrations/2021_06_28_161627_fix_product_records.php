<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class FixProductRecords extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $products = \App\Models\Product::all();

        foreach ($products as $product) {
            $tmp = str_replace(['"\\\\\\"', '\\\\\\""'], '"', $product->drug_ids);
            $product->drug_ids = $tmp;

            $tmp = str_replace('["{', '[{', $product->days_supply_info);
            $tmp = str_replace('}"]', '}]', $tmp);
            $tmp = str_replace('\\\\\\"', '"', $tmp);
            $product->days_supply_info = $tmp;
            $product->save();
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
