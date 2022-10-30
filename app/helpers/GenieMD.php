<?php

namespace GenieMD;

class GenieMD
{
    private $token;
    private $userId;

    /**
     * @return mixed
     */
    public function getToken()
    {
        return $this->token;
    }

    /**
     * @return mixed
     */
    public function getUserId()
    {
        return $this->userId;
    }

    public function login($username, $pass)
    {
        $url = env('GENIEMD_BASE_URL').'/resources/Email/SignIn';

        $data = [
            "email" => $username,
            "password" => $pass,
        ];
        $data = json_encode($data);

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        $headers[] = 'Content-Type:application/json';
        $headers[] = 'Authorization:SharedKey '.env('GENIEMD_SHARED_KEY');
        curl_setopt( $ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        $result = curl_exec($ch);
        $result = json_decode($result, true);
        curl_close($ch);

        if (isset($result['userID'])) {
            $this->userId = $result['userID'];

            $url = env('GENIEMD_BASE_URL').'/resources/IdentityManager/SignIn';

            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
            curl_setopt( $ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
            $result = curl_exec($ch);
            $info = curl_getinfo($ch);
            $result = json_decode($result, true);
            curl_close($ch);

            $this->token = isset($result['token']) ? $result['token'] : null;
        }
    }

    public function register($username, $pass, $user)
    {
        $url = env('GENIEMD_BASE_URL').'/resources/Email/SignUp';

        $data = [
            "email" => $username,
            "password" => $pass,
            "appVersion" => '',
        ];
        $data = json_encode($data);

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        $headers[] = 'Content-Type:application/json';
        $headers[] = 'Authorization:SharedKey '.env('GENIEMD_SHARED_KEY');
        curl_setopt( $ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        $result = curl_exec($ch);
        $info = curl_getinfo($ch);
        $result = json_decode($result, true);
        curl_close($ch);

        if (isset($result['userID'])) {
            $this->login($username, $pass);

            if ($this->getToken()) {
                $this->addToClinic($user);

                $this->updateProfile($user);

            }
        }
    }

    public function addToClinic($user)
    {
        $data = [
            'clinicID' => env('GENIEMD_CLINIC_ID'),
            'patientID' => $user->email,
            "providerID" => '',
            'userID' => $this->getUserId(),
        ];
        $data = json_encode($data);

        $url = env('GENIEMD_BASE_URL').'/resources/Clinics/AddPatient';
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        $headers[] = 'Content-Type:application/json';
        $headers[] = 'Authorization: Bearer '.$this->getToken();
        curl_setopt( $ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        $result = curl_exec($ch);
        $info = curl_getinfo($ch);
        $result = json_decode($result, true);
        curl_close($ch);
    }

    public function updateProfile($user)
    {
        $data = [
            "address" => "",
            "birthdate" => $user->patient ? strtotime($user->patient->date_of_birth) * 1000 : '',
            "bloodType" => '---',
            "cellNumber" => $user->patient ? $user->patient->primary_phone : '',
            "city" => "",
            "country" => "",
            "stringDob" => $user->patient ? $user->patient->date_of_birth : '',
            "email" => $user->email,
            "ethnicity" => "",
            "extraData" => [
                "clinicName" => '',
                "clinicID" => env('GENIEMD_CLINIC_ID'),
                "email" => $user->email,
                "companyCode" => '',
                "dateofbirth" => $user->patient ? $user->patient->date_of_birth : '',
                "governmentID" => '',
                "ms" => '0',
                "notifications" => ["email" => true, "push" => true, "sms" => true],
                "password" => '',
                "phoneNumber" => '',
                "planID" => -1,
                "planMemberCount" => -1,
                "planName" => '',
                "referralCode" => '',
                "emergencyContact" => ["name" => '', "number" => '']
            ],
            "firstName" => $user->first_name,
            "gender" => "0",
            "imageURL" => "https://geniemd-generalfiles.s3.amazonaws.com/e7d20b053ca648249f858c8a6ac49690.jpg?AWSAccessKeyId=AKIAIZH5KUW5NWRU5FDQ&Expires=1932526103&Signature=bSDmT4ISH7onSwX%2FQTx0oNEW0Yg%3D",
            "languageid" => 1,
            "lastName" => $user->last_name,
            "latitude" => '0',
            "locationTime" => time() * 1000,
            "longitude" => '0',
            "oemID" => env('GENIEMD_OEM_ID'),
            "passport" => '',
            "pregnant" => '0',
            "profileEmail" => $user->email,
            "providerStatus" => 'P',
            "screenName" => $user->first_name.' '.$user->last_name,
            "state" => 'CA',
            "updateDirectEmail" => true,
            "userID" => $this->getUserId(),
            "zipCode" => $user->patient ? $user->patient->zip_code : '',
        ];

        $data = json_encode($data);

        $url = env('GENIEMD_BASE_URL').'/resources/Profile/Update';
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        $headers[] = 'Content-Type:application/json';
        $headers[] = 'Authorization: Bearer '.$this->getToken();
        curl_setopt( $ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        $result = curl_exec($ch);
        $info = curl_getinfo($ch);
        $result = json_decode($result, true);
        curl_close($ch);
    }

    public function changePassword($new)
    {
        $data = [
            "oldPassword" => "",
            "newPassword" => $new,
        ];

        $data = json_encode($data);

        $url = env('GENIEMD_BASE_URL').'/resources/IdentityManager/ChangePassword';
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        $headers[] = 'Content-Type:application/json';
        $headers[] = 'Authorization: Bearer '.$this->getToken();
        curl_setopt( $ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        $result = curl_exec($ch);
        $info = curl_getinfo($ch);
        $result = json_decode($result, true);
        curl_close($ch);
    }
}
