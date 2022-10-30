<?php

namespace App\Console\Commands;

use App\Models\OauthClient;
use App\Models\OauthUser;
use App\Models\Patient;
use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Console\Command;
use Str;
use DB;

class RecreatePatients extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'recreate:patients';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Creates user records for each existing patient';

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
        $patients = Patient::select('patients.*')
            ->leftJoin('users as u', 'u.id', '=', 'patients.id')
            ->whereNotNull('patients.email_address')
            ->whereNull('u.id')
            ->get();

        $bar = $this->output->createProgressBar(count($patients));
        $bar->start();

        foreach ($patients as $patient) {
            try {
                DB::connection()->getPdo()->beginTransaction();
                if ($user = User::getOneBy('email', $patient->email_address)) {
                    $user->delete();
                    OauthClient::query()->where('client_id', $patient->email_address)->delete();
                    OauthUser::query()->where('username', $patient->email_address)->delete();
                }

                $patient->medvantx_id = $patient->id;
                $patient->save();

                $data = [
                    'id' => $patient->id,
                    'first_name' => $patient->first_name,
                    'last_name' => $patient->last_name,
                    'email' => $patient->email_address,
                    'role' => User::ROLE_CONSUMER,
                    'password' => Str::random(8),
                    'active' => 0,
                ];

                UserRepository::register($data);
                DB::connection()->getPdo()->commit();
            } catch (\Exception $e) {
                DB::connection()->getPdo()->rollBack();
                echo $e->getMessage();
            }

            $bar->advance();
        }

        $bar->finish();
        echo PHP_EOL;
    }
}
