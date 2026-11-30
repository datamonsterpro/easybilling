<?php

namespace app\components\helpers;

class CsvHelper
{

    public static function csvToArray($csvFile, $separator = ',')
    {
        $file_to_read = fopen($csvFile, 'r');
        while (!feof($file_to_read)) {
            $lines[] = fgetcsv($file_to_read, 1000, $separator);
        }
        fclose($file_to_read);
        return $lines;
    }

}