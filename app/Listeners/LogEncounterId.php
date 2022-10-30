<?php

namespace App\Listeners;

use App\Events\EncounterUpdated;
use Illuminate\Support\Facades\Log;

class LogEncounterId
{
    /**
     * Handle the event.
     *
     * @param  EncounterUpdated  $event
     * @return void
     */
    public function handle(EncounterUpdated $event)
    {
        Log::info(
            "Encounter updated with patient_email " . $event->patient_email .
            ", encounter_id " . $event->encounter_id .
            ", and event_type " . $event->event_type
        );
    }
}
