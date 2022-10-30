<?php


namespace App\Http\Controllers\Webhooks;


use App\Events\EncounterUpdated;
use App\Http\Controllers\ApiController;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class WebhookPatientController extends ApiController
{

    /**
     * Record the encounterId and trigger an event
     *
     * @param Request $request
     * @param string $partner_name
     *
     * @return JsonResponse
     */
    public function updateEncounter(Request $request, string $partner_name): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'encounterId'   => 'required',
            'eventType'     => 'required',
            'patientEmail'  => 'required|email'
        ]);

        if ($validator->fails()) {
            return response()->json(
                [
                    'status' => 'Error',
                    'statusReason' => $validator->errors()->getMessages(),
                ],
                200
            );
        }

        $user = User::select('id')->where('role', 'consumer')->where('email', $request->input('patientEmail'))->first();

        if (!isset($user)) {
            return response()->json(['status' => 'Error', 'statusReason' => 'Patient Not Found'], 200);
        }

        $patient_id = $user['id'];
        $patient = Patient::find($patient_id);

        if (!isset($patient)) {
            return response()->json(['status' => 'Error', 'statusReason' => 'Patient Not Found'], 200);
        }

        event(new EncounterUpdated($patient, $request->input()));

        return response()->json(
            [
                'status' => 'Success',
                'statusReason' => 'The request has succeeded',
            ],
            200
        );
    }
}
