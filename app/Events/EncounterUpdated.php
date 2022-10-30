<?php

namespace App\Events;

use App\Models\Patient;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class EncounterUpdated
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * @var Patient
     */
    public $patient;

    /**
     * @var string
     */
    public $encounter_id;

    /**
     * @var string
     */
    public $event_type;

    /**
     * @var string
     */
    public $patient_email;

    /**
     * Create a new event instance.
     *
     * @param Patient $patient
     * @param array $update_data
     *
     * @return void
     */
    public function __construct(Patient $patient, array $update_data)
    {
        $this->patient = $patient;

        $this->encounter_id = $update_data['encounterId'];
        $this->event_type = $update_data['eventType'];
        $this->patient_email = $update_data['patientEmail'];
    }
}
