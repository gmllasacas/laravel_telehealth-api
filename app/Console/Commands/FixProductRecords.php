<?php

namespace App\Console\Commands;

use App\Models\Drug;
use App\Models\Product;
use Illuminate\Console\Command;

class FixProductRecords extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fix_products';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fixing product records after migration';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $products = Product::all();

        foreach ($products as $product) {
            $tmp = str_replace(['"\\\\\\"', '\\\\\\""', '\\\\\\"'], '"', $product->getRawOriginal('drug_ids'));
            $product->drug_ids = $tmp;

            $tmp = str_replace(['"\\\\\\"', '\\\\\\""', '\\\\\\"'], '"', $product->getRawOriginal('shipping_method_ids'));
            $product->shipping_method_ids = $tmp;

            $tmp = str_replace('["{', '[{', $product->getRawOriginal('days_supply_info'));
            $tmp = str_replace('}"]', '}]', $tmp);
            $tmp = str_replace('\\\\\\"', '"', $tmp);
            $product->days_supply_info = $tmp;

            if ($product->drug_ids && !$product->medication_type) {
                $drugs = Drug::getByIn('id', $product->drug_ids);

                foreach ($drugs as $drug) {
                    $product->medication_type = $drug->medication_type;
                }
            }

            if ($product->days_supply_info) {
                $max_price = 0;

                foreach ($product->days_supply_info as $info) {
                    if (isset($info['price']))
                    {
                        $max_price = $max_price < $info['price'] ? $info['price'] : $max_price;
                    }
                }

                $product->price = $max_price;
            }

            $product->save();
        }
    }
}
