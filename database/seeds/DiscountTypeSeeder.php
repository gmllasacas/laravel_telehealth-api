<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DiscountTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        try {
            //DB::table('visit_types')->truncate();

            DB::table('discount_types')->insert([
                ['id' => 1, 'description' => 'Product'],
                ['id' => 2, 'description' => 'Global Product'],
                ['id' => 3, 'description' => 'Global Tenant'],
                ['id' => 4, 'description' => 'Global'],
            ]);
        } catch (\Throwable $e) {
            Log::info(get_class() . $e->getMessage());
        }
    }
}
