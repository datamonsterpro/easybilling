<?php

namespace app\components\helpers;

use app\components\Logger;

class ZipHelper
{

    public static function unzip($from, $to)
    {
        $zip = new \ZipArchive();
        $res =$zip->open($from);
        if ($res === TRUE) {
            // Unzip Path
            $zip->extractTo($to);
            $zip->close();
            $result = true;
        } else {
            var_dump($res);
            $result = false;
        }
        return $result;
    }

}