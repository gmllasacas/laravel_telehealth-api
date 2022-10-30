<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use DB;

class SetTestPass extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'set_test_pass {email} {password}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Setting test password for user by email. And make that user active.';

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
        $email = $this->argument('email');
        $password = $this->argument('password');

        $user = User::getOneBy('email', $email);
        if (!$user) {
            echo 'Oops! Wrong email!'.PHP_EOL;
            die();
        }

        try {
            DB::connection()->getPdo()->beginTransaction();

            $user->password = bcrypt($password);

            $newSecret = \Illuminate\Support\Str::random(40);
            $client = $user->oauth_client;
            if ($client) {
                $client->client_secret = $newSecret;
                $client->save();
            }

            $oauth_user = $user->oauth_user;
            if ($oauth_user) {
                $oauth_user->password = sha1($newSecret);
                $oauth_user->save();
            }

            $user->active = 1;

            $user->save();

            DB::connection()->getPdo()->commit();
        } catch (Exception $e) {
            DB::connection()->getPdo()->rollBack();
            return $this->returnError($e->getMessage(), $this->status_bad_request);
        }

        echo 'Done!'.PHP_EOL;
    }
}
