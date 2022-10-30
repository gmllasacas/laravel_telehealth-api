<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class NoActivityEmails extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'no_activity_email';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send email when no activity for 1, 12 and 24 hours';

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
        //1 hour ago
        $datetime_from = date('Y-m-d H:i:00', strtotime('-1 hours'));
        $datetime_to = date('Y-m-d H:i:59', strtotime('-1 hours'));

        $items = User::select('users.*')
            ->leftJoin('orders as o', 'users.id', '=', 'o.user_id')
            ->whereNull('o.id')
            ->where('users.role', User::ROLE_CONSUMER)
            ->where('users.created_at', '>=', $datetime_from)
            ->where('users.created_at', '<=', $datetime_to)
            ->get();

        foreach ($items as $user) {
            sendEmail($user->email, 'Uh oh. Did you forget something?', 'no_orders_1h', [
                'name' => $user->first_name,
                'url' => $user->site_url ? $user->site_url : env('ECOMMERCE_PORTAL_BASE_URL'),
            ]);
        }

        //12 hours ago
        $datetime_from = date('Y-m-d H:i:00', strtotime('-12 hours'));
        $datetime_to = date('Y-m-d H:i:59', strtotime('-12 hours'));

        $items = User::select('users.*')
            ->leftJoin('orders as o', 'users.id', '=', 'o.user_id')
            ->whereNull('o.id')
            ->where('users.role', User::ROLE_CONSUMER)
            ->where('users.created_at', '>=', $datetime_from)
            ->where('users.created_at', '<=', $datetime_to)
            ->get();

        foreach ($items as $user) {
            sendEmail($user->email, 'We’re ready if you’re ready', 'no_orders_12h', [
                'name' => $user->first_name,
                'url' => $user->site_url ? $user->site_url : env('ECOMMERCE_PORTAL_BASE_URL'),
            ]);
        }

        //24 hours ago
        $datetime_from = date('Y-m-d H:i:00', strtotime('-24 hours'));
        $datetime_to = date('Y-m-d H:i:59', strtotime('-24 hours'));

        $items = User::select('users.*')
            ->leftJoin('orders as o', 'users.id', '=', 'o.user_id')
            ->whereNull('o.id')
            ->where('users.role', User::ROLE_CONSUMER)
            ->where('users.created_at', '>=', $datetime_from)
            ->where('users.created_at', '<=', $datetime_to)
            ->get();

        foreach ($items as $user) {
            sendEmail($user->email, 'Your therapy is waiting!', 'no_orders_24h', [
                'name' => $user->first_name,
                'url' => $user->site_url ? $user->site_url : env('ECOMMERCE_PORTAL_BASE_URL'),
            ]);
        }
    }
}
