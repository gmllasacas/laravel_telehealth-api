<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Str;
use DB;

class UpdatePasswordRemind extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'password:update_remind';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send reminder to set user password after migration';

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
            ->whereNotNull('reset_password')
            ->get();

        $bar = $this->output->createProgressBar(count($users));
        $bar->start();

        foreach ($users as $user) {
            try {
                DB::connection()->getPdo()->beginTransaction();

                $url = $user->role == User::ROLE_CONSUMER ? env('ECOMMERCE_PORTAL_BASE_URL') : env('MANUFACTURER_PORTAL_BASE_URL');
                $tpl_data = [
                    'reset_password' => $user->reset_password,
                    'url' => $url,
                    'user' => $user,
                ];

                sendEmail($user->email, 'Reminder: We need you to update your password', 'update_pass_remind', $tpl_data);

                DB::connection()->getPdo()->commit();
            } catch (\Exception $e) {
                DB::connection()->getPdo()->rollBack();
                echo $e->getMessage();
            }

            $bar->advance();

            die();
        }

        $bar->finish();
        echo PHP_EOL;
    }
}
