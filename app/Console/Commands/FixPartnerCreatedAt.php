<?php

namespace App\Console\Commands;

use App\Models\Partner;
use Illuminate\Console\Command;

class FixPartnerCreatedAt extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fix_partner_created_at';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fixing partner created at after migration';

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
        $items = Partner::all();

        foreach ($items as $item) {
            $item->created_at = $item->user ? $item->user->created_at : $item->created_at;
            $item->save();
        }
    }
}
