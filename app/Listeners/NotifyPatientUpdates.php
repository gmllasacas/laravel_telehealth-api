<?php

namespace App\Listeners;

use App\Events\EncounterUpdated;
use Illuminate\Support\Facades\Log;

class NotifyPatientUpdates
{
    /**
     * Handle the event.
     *
     * @param  EncounterUpdated  $event
     * @return void
     */
    public function handle(EncounterUpdated $event)
    {
        try {
            switch ($event->event_type) {
                case 'visit:completed':
                    // Test send
                    sendEmail('admin@test.com', "Your doctor's visit is done", 'telehealth_visit_completed', [
                        'name' => $event->patient->user->first_name,
                    ]);

                    sendEmail($event->patient->user->email, "Your doctor's visit is done", 'telehealth_visit_completed', [
                        'name' => $event->patient->user->first_name,
                    ]);

                    Log::info(
                        "Notification sent for event_type " . $event->event_type .
                        ", encounter_id " . $event->encounter_id .
                        ", and patient_email " . $event->patient_email
                    );
                    break;

                case 'rx:denied':
                    // Test send
                    sendEmail('admin@test.com', "Update on your prescription status", 'telehealth_rx_denied', [
                        'name' => $event->patient->user->first_name,
                    ]);

                    sendEmail($event->patient->user->email, "Update on your prescription status", 'telehealth_rx_denied', [
                        'name' => $event->patient->user->first_name,
                    ]);

                    Log::info(
                        "Notification sent for event_type " . $event->event_type .
                        ", encounter_id " . $event->encounter_id .
                        ", and patient_email " . $event->patient_email
                    );
                    break;

                default:
                    Log::info(
                        "Notification don't sent for event_type " . $event->event_type .
                        ", encounter_id " . $event->encounter_id .
                        ", and patient_email " . $event->patient_email
                    );
                    break;
            }

        } catch (\Throwable $e) {
            Log::error(
                "Error sendind notification for event_type " . $event->event_type .
                ", encounter_id " . $event->encounter_id .
                ", and patient_email " . $event->patient_email .
                ", error: " . $e->getMessage()
            );

            throw $e;
        }
    }
}
