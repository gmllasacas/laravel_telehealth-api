<?php

namespace App\Console\Commands;

use App\Models\Patient;
use Illuminate\Console\Command;
use MedvantxIntegration\MedvantxIntegration;

class ResendPatient extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'resend_patient';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Resend patients to Mdv';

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
        $patients = [
            '20b68085-475f-4ae0-88bd-cb96aae88ae4',
            '4840d987-919c-4eea-98f3-4013c3f9dd31'
        ];

        $integration = new MedvantxIntegration();
        foreach ($patients as $item) {
            $patient = Patient::find($item);

            echo $item . PHP_EOL;
            if ($patient) {
                $mdv_id = $integration->setPatient($patient, $patient->medvantx_id);
                echo $mdv_id . PHP_EOL;
            }
        }
    }
}
