<?php

namespace app\components\common;
use GuzzleHttp\Client;

class AppServiceApiClient
{
    protected $lastHttpCode;

    protected $lastResponse;

    protected $logApiErrors = true;

    protected $handleId;

    public function __construct()
    {
        $this->handleId = rand(1000, 9999) . '.' . rand(1000, 9999);
        $this->init();
    }

    /**
     * @return bool
     */
    public function checkConnection()
    {
        return true;
    }

    protected function init()
    {

    }

    /**
     * @return Client
     */
    protected static function getHttpClient()
    {
        return new Client();
    }

    public function getLastResponse()
    {
        return $this->lastResponse;
    }

    public function setLogApiErrors($value)
    {
        $this->logApiErrors = $value;
    }
}