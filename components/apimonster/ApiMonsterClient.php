<?php

namespace app\components\apimonster;

class ApiMonsterClient
{

    private $endpoint;

    private $lastHttpCode;

    private $lastResponse;

    private $lastError;

    public function __construct($endpoint)
    {
        $this->endpoint = $endpoint;
    }

    public function sendWebhook($params)
    {
        $this->sendRequest($params);
    }

    private function sendRequest($params)
    {
        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $this->endpoint);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_POST, count($params));
        curl_setopt($ch, CURLOPT_POSTFIELDS, $params);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);

        $output = curl_exec($ch);

        if ($output === false) {
            $this->lastError = curl_error($ch);
        } else {
            $this->lastResponse = $output;
        }
        $this->lastHttpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        $result = $this->lastHttpCode == 200;

        curl_close($ch);

        return $result;
    }

    public function getLastResponse()
    {
        return $this->lastResponse;
    }

    public function getLastHttpCode()
    {
        return $this->lastHttpCode;
    }

    public function getLastError()
    {
        return $this->lastError;
    }

}