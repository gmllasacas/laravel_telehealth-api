<?php

namespace App\Console\Commands;

use App\Models\OauthClient;
use App\Models\OauthUser;
use App\Models\Order;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Console\Command;
use DB;

class ChangeUserEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'change_user_email {old_email} {new_email}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update user email and all related records.';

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
        $old_email = $this->argument('old_email');
        $new_email = $this->argument('new_email');

        $user = User::getOneBy('email', $old_email);
        if (!$user) {
            echo 'Oops! Wrong email!'.PHP_EOL;
            die();
        }

        try {
            DB::connection()->getPdo()->beginTransaction();

            User::query()
                ->where('email', $old_email)
                ->update(['email' => $new_email]);

            OauthClient::query()
                ->where('client_id', $old_email)
                ->update(['client_id' => $new_email]);

            OauthUser::query()
                ->where('username', $old_email)
                ->update(['username' => $new_email]);

            Order::query()
                ->where('email', $old_email)
                ->update(['email' => $new_email]);

            Patient::query()
                ->where('email_address', $old_email)
                ->update(['email_address' => $new_email]);

            DB::connection()->getPdo()->commit();
        } catch (Exception $e) {
            DB::connection()->getPdo()->rollBack();
            return $this->returnError($e->getMessage(), $this->status_bad_request);
        }

        echo 'Done!'.PHP_EOL;
    }
}
