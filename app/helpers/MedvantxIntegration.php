<?php

namespace MedvantxIntegration;


use App\Models\AuditLog;
use App\Models\Order;
use App\Models\Patient;

class MedvantxIntegration
{
    private $token;

    public function __construct()
    {
        $this->auth();
    }

    public function auth()
    {
        $url = env('MEDVANTX_INTEGRATE_DOMAIN').'/api/v1.0/signin';

        $data = [
            'username' => env('MEDVANTX_INTEGRATE_LOGIN'),
            'password' => env('MEDVANTX_INTEGRATE_PASS'),
        ];
        $data = json_encode($data);

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        $headers[] = 'Content-Type:application/json';
        curl_setopt( $ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        $result = curl_exec($ch);
        $result = json_decode($result, true);
        curl_close($ch);

        if (isset($result['access_token'])) {
            $this->token = $result['access_token'];
        }
    }

    public function setPatient($patient, $mdv_id = null)
    {
        $user = $patient->user;

        $data = [
            'patient' => [
                "Id" => $user->id,
                "firstName" => $user->first_name,
                "lastName" => $user->last_name,
                "primaryPhone" => $patient->primary_phone,
                "alternatePhone" => $patient->alternate_phone,
                "dateOfBirth" => $patient->date_of_birth,
                "emailAddress" => $user->email,
                "gender" => $patient->gender,
                'zipCode' => $patient->zip_code,
            ],
        ];

        if ($mdv_id) {
            $data['patient']['id'] = $mdv_id;
        }

        if ($patient->addresses) {
            $data['addresses'] = [];
            $zipcode = null;
            foreach ($patient->addresses as $address) {
                if (!$zipcode && $address->zip_code) {
                    $zipcode = $address->zip_code;
                }
                if ($address->is_primary && $address->zip_code) {
                    $zipcode = $address->zip_code;
                }
                $data['addresses'][] = [
                    "Id" => $address->id,
                    "firstName" => $address->first_name ? $address->first_name : $user->first_name,
                    "lastName" => $address->last_name ? $address->last_name : $user->last_name,
                    "addressType" => $address->type ? strtoupper($address->type).'_ADDRESS' : null,         // RESIDENTIAL_ADDRESS,BILLING_AD
                    "address1" => $address->primary_address,
                    "address2" => $address->secondary_address ? $address->secondary_address : null,
                    "address3" => null,
                    "city" => $address->city,
                    "stateCode" => $address->state,
                    "zipCode" => $address->zip_code,
                ];
            }
        }

        if ($patient && $patient->credit_cards) {
            $data['creditCards'] = [];
            foreach ($patient->credit_cards as $cc) {
                $data['creditCards'][] = [
                    "Id" => $cc->id,
                    "lastFourDigit" => $cc->cc_last_four_digit,
                    "cardType" => $cc->cc_type,         //  AMERICAN_EXPRESS, DISCOVER, M
                    "expiryDate" => $cc->cc_expiry_date,
                    "billingId" => $cc->billing_id,
                    "billingAddress" => $cc->billing_addr,
                    "billingZip" => $cc->billing_zip,
                    "cardHolderName" => $cc->cc_holder_name,
                    "isActive" => (bool) $cc->is_active,
                    "isOneTime" => (bool) $cc->is_one_time,
                ];
            }
        }

        if ($patient && $patient->allergies) {
            $data['allergies'] = [];
            foreach ($patient->allergies as $allergy) {
                $data['allergies'][] = [
                    "Id" => $allergy->id,
                    "name" => $allergy->name,
                    "desc" => $allergy->description,
                ];
            }
        }

        if ($patient && $patient->medicalconditions) {
            $data['medicalConditions'] = [];
            foreach ($patient->medicalconditions as $medicalcondition) {
                $data['medicalConditions'][] = [
                    "Id" => $medicalcondition->id,
                    "name" => $medicalcondition->name,
                    "desc" => $medicalcondition->description,
                ];
            }
        }

        if ($patient && $patient->medications) {
            $data['medications'] = [];
            foreach ($patient->medications as $medication) {
                $data['medications'][] = [
                    "Id" => $medication->id,
                    "name" => $medication->name,
                    "desc" => $medication->description,
                ];
            }
        }

        $url = env('MEDVANTX_INTEGRATE_DOMAIN').'/api/v1.0/patient';
        $method = 'POST';
        if ($mdv_id) {
            $url .= '/'.$mdv_id;
            $method = 'PUT';
        }
        $data = json_encode($data);

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        $headers[] = 'Content-Type:application/json';
        $headers[] = 'AUTHORIZATION:Bearer '.$this->token;
        curl_setopt( $ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        $result = curl_exec($ch);
        $result = json_decode($result, true);
        curl_close($ch);

        if ($result && isset($result['patient']['id'])) {
            if (!$patient->medvantx_id) {
                $patient->medvantx_id = $result['patient']['id'];
                $patient->save();
            }
            return $result['patient']['id'];
        } elseif (isset($result['statusMessage'])) {
            throw new \Exception('Medvantx Integration Error: '.$result['statusMessage']);
        }

        return null;
    }

    public function createOrder($order, $patient, $additional_data = [])
    {
        $data = [
            "orderType" => $order->getMdvType(),
            "Id" => $order->id,
            "shippingId" => $order->medvantx_shipping_id, //new field for shipping method id
            "shipToFirstName" => $patient->user ? $patient->user->first_name : null,
            "shipToLastName" => $patient->user ? $patient->user->last_name : null,
            "shipToAddress" => $order->shipping_address ? $order->shipping_address->primary_address : null,
            "shipToAddress2" => $order->shipping_address ? $order->shipping_address->secondary_address : null,
            "shipToCity" => $order->shipping_address ? $order->shipping_address->city : null,
            "shipToStateCode" => $order->shipping_address ? $order->shipping_address->state : null,
            "shipToZipCode" => $order->shipping_address ? $order->shipping_address->zip_code : null,
            "shipAmount" => $order->shipping_amount,
            "npi" => $order->prescription ? $order->prescription->doctor_npi : $order->doctor_npi, // add new field doctor_npi to prescriptions
            "requestedRx" => [
                "rxId" => $order->prescription ? $order->prescription->medvantx_id : null, // new prescription medvantx id field
                "quantity" => 1,
            ],
            "pharmacy" => [
                "name" => $order->pharmacy_name,
                "address" => $order->pharmacy_address_1,
                "stateCode" => $order->pharmacy_state,
                "city" => $order->pharmacy_city,
                "zipCode" => $order->pharmacy_zipcode,
                "phoneNumber" => $order->pharmacy_phone,
            ],
            "orderTxn" => [
                "Id" => $order->payment ? $order->payment->id : null,
                "ccId" => $order->payment ? $order->payment->cc_id : null,
                "txnAmount" => $order->payment ? $order->payment->trans_amount : null,
                "txnNumber" => $order->payment ? $order->payment->trans_uuid : null,
            ],
            "orderLine" => [
                [
                    "rxId" => $order->prescription ? $order->prescription->medvantx_id : null,
                    "qtyOrdered" => 1,
                ]
            ],
            "requestedDrugs" => null,
        ];

        $quantity = 0;
        foreach ($order->line_items as $item) {
            $data['requestedDrugs'][] = [
                "ndc" => $item->product_ndc,
                "quantity" => $item->quantity ? $item->quantity : 1,
                "productDisplayName" => $item->product_display_name,
            ];
            $quantity += $item->quantity ? $item->quantity : 1;

            if ($item->product_id) {
                $data['productId'] = $item->product_id;
            }
        }
        $data['requestedRx']['quantity'] = $quantity ? $quantity : 1;
        $data['orderLine'][0]['qtyOrdered'] = $quantity ? $quantity : 1;

        if ($order->rx_type == Order::RX_TYPE_REQUEST) {
            $data['doctorDetails'] = [
                "npi" => isset($additional_data['doctor_npi']) ? (string) $additional_data['doctor_npi'] : '',
                "firstName" => isset($additional_data['doctor_first_name']) ? $additional_data['doctor_first_name'] : '',
                "lastName" => isset($additional_data['doctor_last_name']) ? $additional_data['doctor_last_name'] : '',
                "registrationNumber" => isset($additional_data['doctor_reg_number']) ? $additional_data['doctor_reg_number'] : '',
                "address1" => isset($additional_data['doctor_address']) ? $additional_data['doctor_address'] : '',
                "city" => isset($additional_data['doctor_city']) ? $additional_data['doctor_city'] : '',
                "state" => isset($additional_data['doctor_state']) ? $additional_data['doctor_state'] : '',
                "zip" => isset($additional_data['doctor_zip']) ? $additional_data['doctor_zip'] : '',
                "phone" => isset($additional_data['doctor_phone']) ? $additional_data['doctor_phone'] : '',
                "fax" => isset($additional_data['doctor_fax']) ? $additional_data['doctor_fax'] : '',
                "email" => isset($additional_data['doctor_email']) ? $additional_data['doctor_email'] : ''
            ];
        }

        $url = env('MEDVANTX_INTEGRATE_DOMAIN').'/api/v1.0/patient/'.$patient->medvantx_id.'/order';
        $data = json_encode($data);

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        $headers[] = 'Content-Type:application/json';
        $headers[] = 'AUTHORIZATION:Bearer '.$this->token;
        curl_setopt( $ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        $result = curl_exec($ch);
        $result = json_decode($result, true);
        $info = curl_getinfo($ch);
        curl_close($ch);

        if ($result && isset($result['id'])) {
            return $result['id'];
        } elseif (isset($result['statusMessage']) || isset($result['message'])) {
            $message = isset($result['statusMessage']) ? $result['statusMessage'] : $result['message'];

            //echo $result['statusMessage'];
            throw new \Exception('Medvantx Integration Error: '.$message);
        }

        return null;
    }

    public function pullPatients()
    {
        $url = env('MEDVANTX_INTEGRATE_DOMAIN').'/api/v1.0/patients';

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
        $headers[] = 'Content-Type:application/json';
        $headers[] = 'AUTHORIZATION:Bearer '.$this->token;
        curl_setopt( $ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        $result = curl_exec($ch);
        $result = json_decode($result, true);
        curl_close($ch);

        if ($result && isset($result[0])) {
            return $result;
        }

        return null;
    }

    public function pullPrescriptions($patient_id)
    {
        $url = env('MEDVANTX_INTEGRATE_DOMAIN').'/api/v1.0/patient/'.$patient_id.'/prescriptions';

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
        $headers[] = 'Content-Type:application/json';
        $headers[] = 'AUTHORIZATION:Bearer '.$this->token;
        curl_setopt( $ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        $result = curl_exec($ch);
        $result = json_decode($result, true);
        curl_close($ch);

        if ($result && isset($result[0])) {
            return $result;
        }

        return null;
    }

    public function pullOrders($patient_id)
    {
        $url = env('MEDVANTX_INTEGRATE_DOMAIN').'/api/v1.0/patient/'.$patient_id.'/orders';

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
        $headers[] = 'Content-Type:application/json';
        $headers[] = 'AUTHORIZATION:Bearer '.$this->token;
        curl_setopt( $ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        $result = curl_exec($ch);
        $result = json_decode($result, true);

        $info = curl_getinfo($ch);
        curl_close($ch);
        if ($result && isset($result[0])) {
            return $result;
        }
        if ($info['http_code'] != 200) {
            var_dump($result, $info['url'], $info['http_code']);
        }

        return null;
    }
}
