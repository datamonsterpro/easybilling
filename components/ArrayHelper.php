<?php


namespace app\components;


class ArrayHelper extends \yii\helpers\ArrayHelper
{


    public static function getSumValue($rows, $key)
    {
        $result = 0;
        foreach ($rows as $row) {
            $result += $row[$key];
        }
        return $result;
    }
    public static function splitByChunks($array, $chunkSize = 10)
    {
        $result = [];
        for ($i = 0; $i < count($array); $i += $chunkSize) {
            $result[] = array_slice($array, $i, $chunkSize);
        }
        return $result;
    }

    /**
     * @param $str
     * @param string $delimiter
     * @return array
     */
    public static function safeExplode($str, $delimiter = ',')
    {
        $result = [];
        if ($str) {
            $chunks = explode($delimiter, $str);
            foreach ($chunks as $chunk) {
                $chunk = trim($chunk);
                if ($chunk) {
                    $result[] = $chunk;
                }
            }
        }
        $result = array_unique($result);
        return $result;
    }

}