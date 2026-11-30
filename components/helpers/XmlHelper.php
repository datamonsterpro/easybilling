<?php

namespace app\components\helpers;

class XmlHelper
{

    public static function xmlToArray($content)
    {
        $xml = simplexml_load_string($content);
        $con = json_encode($xml);
        $result = json_decode($con, true);
        return $result;
    }

}