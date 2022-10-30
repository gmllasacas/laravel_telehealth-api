<?php

namespace DevelopersIntegration;


use App\Models\Order;

class DevelopersIntegration
{
    private $token;

    public function __construct()
    {
        $this->auth();
    }

    public function auth()
    {
        $url = env('DEVELOPERS_INTEGRATE_DOMAIN').'/api/v1/auth/get_token';

        $data = [
            'email' => env('DEVELOPERS_INTEGRATE_LOGIN'),
            'password' => env('DEVELOPERS_INTEGRATE_PASS'),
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

    public function setEvent($order_num, $event, $tracking = null)
    {
        $url = env('DEVELOPERS_INTEGRATE_DOMAIN')."/api/v1/order/{$order_num}/set-event";

        $data = [
            'event_type' => 'order.'.$event,
            'tracking_id' => $tracking,
        ];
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
    }
}
