<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Mail;

class SendEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $data;

    /**
    * Create a new job instance.
    *
    * @return void
    */
    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
    * Execute the job.
    *
    * @return void
    */
    public function handle(Mail $mailer)
    {
        $tpl = $this->data['tpl'];
        $tpl_data = $this->data['tpl_data'];
        $to = $this->data['to'];
        $subject = $this->data['subject'];
        $bcc = $this->data['bcc'];
        $attachments = $this->data['attachments'];

        try {
            $mailer::send($tpl, $tpl_data, function ($message) use ($to, $subject, $bcc, $attachments) {
                $message->to($to);
                $message->subject($subject);

                if ($bcc) {
                    $message->bcc($bcc);
                }

                foreach ($attachments as $filePath) {
                    $message->attach($filePath);
                }
            });
        } catch (\Exception $e) {
            echo $e->getMessage();
        }
    }
}
