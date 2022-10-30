<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Models\UIBlock;
use Illuminate\Console\Command;

class SetProductImages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'set_product_images';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Set product logo and background_photo after migration';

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
            $block = UIBlock::getByProductIdAndType($product->id, 'header');
            if ($block) {
                $attr = json_decode($block->attributes, true);
                if (isset($attr['logo']) && $attr['logo'] && strpos($attr['logo'], 'http') !== false) {
                    $product->logo = $attr['logo'];
                }
            }

            $product->save();
        }
    }
}
