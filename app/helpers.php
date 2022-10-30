<?php

use Illuminate\Support\Facades\DB;

function getAPIMultipleDataTemplate()
{
    return array(
        'total' => null,
        'offset' => null,
        'limit' => null,
        'items' => array(),
    );
}

function sendEmail($to, $subject, $tpl, $tpl_data, $delay = null, $bcc = null, $attachments = [])
{
    try {
        $tpl = 'emails.' . $tpl;

        $data = [
            'to' => $to,
            'tpl' => $tpl,
            'tpl_data' => $tpl_data,
            'subject' => $subject,
            'bcc' => $bcc,
            'attachments' => $attachments,
        ];

        if ($delay) {
            \App\Jobs\SendEmail::dispatch($data)->delay(now()->addMinutes($delay));
        } else {
            \App\Jobs\SendEmail::dispatch($data);
        }
    } catch (Exception $e) {
        return $e->getMessage();
    }
}

function fix_json_decode($s)
{
    if (substr($s, 0, 1) == '{') {
        $s[0] = "[";
    }
    if (substr($s, -1) == '}') {
        $s[strlen($s) - 1] = "]";
    }
    $s = str_replace(
        array('"',  "'"),
        array('\"', '"'),
        $s
    );

    $s = preg_replace('/(\w+):/i', '"\1":', $s);
    $json = json_decode($s, true);
    if (!$json && $s) {
        $s = trim($s, '[]');
        $arr = explode(', ', $s);

        return $arr;
    }

    return $json;
}

function peerRequest($method, $url, $data = null)
{
    $curl = curl_init();

    $url = config('app.peer_api') . $url;

    $data = $data ? json_encode($data) : $data;

    curl_setopt_array($curl, array(
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_POSTFIELDS => $data,
        CURLOPT_HTTPHEADER => ['Content-Type:application/json'],
    ));

    $response = curl_exec($curl);

    curl_close($curl);
}

function genieMdRegister($username, $pass)
{
    $url = 'https://dev.geniemd.net/ivisit.ComV5.00/resources/IdentityManager/Register';

    $data = [
        "username" => $username,
        "password" => $pass,
        "oemId" => "199",
        "languageId" => 1
    ];
    $data = json_encode($data);

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    $headers[] = 'Content-Type:application/json';
    $headers[] = 'Authorization:SharedKey ' . env('GENIEMD_SHARED_KEY');
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
    $result = curl_exec($ch);
    $info = curl_getinfo($ch);
    $result = json_decode($result, true);
    curl_close($ch);
}

function isJson($string)
{
    if (is_string($string)) {
        json_decode($string);
        return json_last_error() === JSON_ERROR_NONE;
    } else {
        return false;
    }
}

function sendSMS($to, $text)
{
    try {
        $data = [
            'to' => $to,
            'parameters' => [
                'text' => $text,
            ],
        ];

        \App\Jobs\SendSMS::dispatch($data);
    } catch (Exception $e) {
        return $e->getMessage();
    }
}

/**
    * description
    *
    * @param
    * @return
*/
function getUniqueProductByNDC($ndc, $tenant)
{
    $drug = DB::table('drugs')->where('ndc', $ndc)->first();

    $product = DB::table('products')
        ->when($tenant, function ($query) use ($tenant) {
            return $query->where('tenant_id', '=', $tenant);
        })
        ->where('drug_ids', 'like', '%' . $drug->id . '%')
        ->get();

    if ($product->count() == 1) {
        return $product->first();
    }

    return false;
}
