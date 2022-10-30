<?php

namespace App\Console\Commands;

use App\Models\Tenant;
use App\Models\User;
use App\Models\Order;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Str;
use DB;
use Carbon\Carbon;

class UserListReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'userlist {tenant_id} {email}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Get the total and outreach list of users from a tenant';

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
        $tenant_id = $this->argument('tenant_id');
        $firstDayofPreviousMonth = Carbon::now()->startOfMonth()->subMonthsNoOverflow()->toDateString();
        $lastDayofPreviousMonth = Carbon::now()->subMonthsNoOverflow()->endOfMonth()->toDateString();

        $tenant = Tenant::findOrFail($tenant_id);

        $result = User::select('users.*')
            ->where('tenant_id', $tenant_id)
            ->get();

        $result_2 = User::select('users.*')
            ->where('tenant_id', $tenant_id)
            ->whereBetween('created_at', [$firstDayofPreviousMonth, $lastDayofPreviousMonth])
            ->get();

        $columns = array('First Name', 'Email Address');

        $pathTotal = storage_path('app/public/total_users_' . \date('Y-m-d') . '.csv');
        $pathPastMonth = storage_path('app/public/past_month_outreach_users_' . \date('Y-m-d') . '.csv');

        $fileTotal = fopen($pathTotal, 'w');
        $filePastMonth = fopen($pathPastMonth, 'w');

        $attachments = [
            $pathTotal,
            $pathPastMonth
        ];

        $bar = $this->output->createProgressBar(count($result) + count($result_2));
        $bar->start();
        try {
            fputcsv($fileTotal, ['User name', 'Email']);
            foreach ($result as $item) {
                fputcsv($fileTotal, [$item->first_name . ' ' . $item->last_name, $item->email]);
                $bar->advance();
            }
            fclose($fileTotal);

            fputcsv($filePastMonth, ['User name', 'Email', 'Created']);
            foreach ($result_2 as $item) {
                $count = Order::where('user_id', $item->id)->count();
                if ($count == 0) {
                    fputcsv($filePastMonth, [$item->first_name . ' ' . $item->last_name, $item->email, $item->created_at]);
                }

                $bar->advance();
            }
            fclose($filePastMonth);

            sendEmail(
                $email,
                'Total and Outreach User lists',
                'user_list_notification',
                [
                    'tenant' => $tenant,
                    'dates' => 'From ' . $firstDayofPreviousMonth . ' to ' . $lastDayofPreviousMonth
                ],
                null,
                null,
                $attachments
            );
        } catch (\Exception $e) {
            echo $e->getMessage();
        }

        Storage::disk('local')->delete($attachments);

        $bar->finish();
        echo PHP_EOL;
    }
}
