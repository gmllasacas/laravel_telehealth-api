<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Str;
use DB;

class UpdatePasswordRequest extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'password:update_request';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send request to set user password after migration';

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
        $users = User::select('users.*')
            ->where('password', '')
            ->whereNull('reset_password')
            ->get();

        $bar = $this->output->createProgressBar(count($users));
        $bar->start();

        foreach ($users as $user) {
            try {
                DB::connection()->getPdo()->beginTransaction();

                $reset_hash = sha1(Str::random(20) . time());
                $user->reset_password = $reset_hash;
                $user->save();

                $url = $user->role == User::ROLE_CONSUMER ? env('ECOMMERCE_PORTAL_BASE_URL') : env('MANUFACTURER_PORTAL_BASE_URL');
                $tpl_data = [
                    'reset_password' => $reset_hash,
                    'url' => $url,
                    'user' => $user,
                ];

                sendEmail($user->email, 'We need you to update your password', 'update_pass_request', $tpl_data);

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
