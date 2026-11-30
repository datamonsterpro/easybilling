<?php

namespace app\components\helpers;

class ParserHelper
{
    public static function clearEmail($value)
    {
        $items = [
            [
                'pattern' => '/^[\d\+\-]{2,20}/m',
                'replacement' => '',
            ],
            [
                'pattern' => '/[\d\+\-]{1,20}$/m',
                'replacement' => '',
            ]
        ];
        $result = strtolower($value);
        foreach ($items as $item) {
            $result = preg_replace($item['pattern'], $item['replacement'], $result);
        }

        $items = [
            [
                'search' => 'INSTAGRAM',
                'replace' => '',
            ],
            [
                'search' => 'WhatsApp',
                'replace' => '',
            ],
            [
                'search' => 'Telegram',
                'replace' => '',
            ]
        ];

        foreach ($items as $item) {
            $search = strtolower($item['search']);
            $result = str_replace($search, $item['replace'], $result);
        }


        return trim($result);
    }

    public static function clearEmailList($value)
    {
        $items = ArrayHelper::safeExplode($value, ',');
        $chunks = [];
        foreach ($items as $item) {
            $value = self::clearEmail($item);
            if ($value) {
                $chunks[] = $value;
            }
        }

        $result = null;

        if ($chunks) {
            $result = implode(',', $chunks);
        }

        return $result;
    }

}