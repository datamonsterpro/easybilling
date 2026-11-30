<?php

namespace app\components\helpers;

class LocaleHelper
{

    const LOCALE_EN = 'en-EN';
    const LOCALE_RU = 'ru-RU';

    public static function getLocale()
    {
        return self::LOCALE_RU;
    }

    public static function isRuRegion()
    {
        return self::getLocale() === self::LOCALE_RU;
    }


    public static function getCurrencyCode()
    {
        return 'RUB';
    }

}