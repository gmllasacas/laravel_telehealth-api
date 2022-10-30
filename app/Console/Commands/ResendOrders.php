<?php

namespace App\Console\Commands;

use App\Models\Order;
use Illuminate\Console\Command;
use MedvantxIntegration\MedvantxIntegration;

class ResendOrders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'resend_orders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Resend orders to Mdv';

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
        $items = Order::query()
            ->whereNull('medvantx_id')
            ->where('created_at', '>', '2021-10-06 00:00:00')
            ->get();

        $doctor_details = [
            2384 => [
                'doctor_zip' => '43560',
                'doctor_first_name' => 'PHILLIP',
                'doctor_last_name' => 'FISHER',
                'doctor_city' => 'SYLVANIA',
                'doctor_phone' => '419-517-1001',
                'doctor_npi' => '1043298250',
                'doctor_reg_number' => '',
                'doctor_address' => '7640 W. SYLVANIA',
                'doctor_state' => 'OH',
                'doctor_fax' => '419-517-1021',
                'doctor_email' => '',
            ],
        ];

        $integration = new MedvantxIntegration();
        foreach ($items as $item) {
            echo $item->id . PHP_EOL;
            if ($item->patient) {
                $input = isset($doctor_details[$item->id]) ? $doctor_details[$item->id] : [];

                $item->medvantx_id = $integration->createOrder($item, $item->patient, $input);
                $item->save();

                echo $item->medvantx_id . PHP_EOL;
            }
        }
    }
}
