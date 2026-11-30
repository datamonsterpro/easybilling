<?php

namespace app\components\helpers;

class PdfHelper
{

    public static function generateSeparator($rows)
    {
        $result = null;
        for ($i = 1; $i <= $rows; $i++) {
            $result .= '<br>';
        }
        return $result;
    }

}