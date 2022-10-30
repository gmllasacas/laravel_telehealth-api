<?php

namespace App\Console\Commands;

use App\Models\DrugStyle;
use App\Models\Product;
use App\Models\UIBlock;
use Illuminate\Console\Command;

class FixMediaUrls extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fix_media_url';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fixing media urls';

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
        $items = DrugStyle::query()
            ->whereNotNull('checkout_url')
            ->where('checkout_url', '<>', '')
            ->get();

        foreach ($items as $item) {
            Product::query()
                ->where('drug_ids', 'LIKE', '%'.$item->id.'%')
                ->whereNull('checkout_url')
                ->update(['checkout_url' => $item->checkout_url]);
        }

        $map = [
            'https://ecommercemediastorage.blob.core.windows.net' => env('AZURE_STORAGE_URL'),
            'https://ecommercedatastorage.blob.core.windows.net' => env('AZURE_STORAGE_URL'),
        ];

        foreach ($map as $orig => $replace) {
            $items = UIBlock::query()
                ->where('attributes', 'LIKE', '%'.$orig.'%')
                ->get();

            foreach ($items as $item) {
                $item->attributes = str_replace($orig, $replace, $item->attributes);
                $item->save();
            }

            $items = Product::query()
                ->where('checkout_url', 'LIKE', '%'.$orig.'%')
                ->get();
            foreach ($items as $item) {
                $item->checkout_url = str_replace($orig, $replace, $item->checkout_url);
                $item->save();
            }
        }
    }
}
