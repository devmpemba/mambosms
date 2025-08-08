<?php

namespace SalymMbise\MamboSMS;

class MamboSMS
{
    private $baseUrl;
    private $bearerToken;

    public function __construct($baseUrl, $bearerToken)
    {
        $this->baseUrl = rtrim($baseUrl, '/');
        $this->bearerToken = $bearerToken;
    }

    private function request($method, $endpoint, $data = [])
    {
        $url = $this->baseUrl . $endpoint;

        $headers = [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $this->bearerToken
        ];

        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_CUSTOMREQUEST, strtoupper($method));
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

        if (!empty($data) && $method !== 'GET') {
            curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data));
        }

        $response = curl_exec($curl);
        $error = curl_error($curl);
        curl_close($curl);

        if ($error) {
            return ['success' => false, 'error' => $error];
        }

        return json_decode($response, true);
    }

    public function sendSingleSMS($senderId, $message, $mobile)
    {
        return $this->request('POST', '/api/v1/sms/single', [
            'sender_id' => $senderId,
            'message'   => $message,
            'mobile'    => $mobile
        ]);
    }

    public function sendBulkSMS($senderId, $message)
    {
        return $this->request('POST', '/api/v1/sms/bulk', [
            'sender_id' => $senderId,
            'message'   => $message
        ]);
    }

    public function checkBalance()
    {
        return $this->request('GET', '/api/v1/sms/balance');
    }
}
