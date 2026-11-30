<?php
/**
 * Created by PhpStorm.
 * User: aleksey
 * Date: 20.02.18
 * Time: 13:29
 */

namespace app\components\helpers;

use app\components\Translate;
use Yii;

/**
 * Class LangHelper
 * @package app\components\helpers
 */
class LangHelper
{
    //https://ru.wikipedia.org/wiki/%D0%9A%D0%BE%D0%B4%D1%8B_%D1%8F%D0%B7%D1%8B%D0%BA%D0%BE%D0%B2
    public const LANG_EN = 'en';
    public const LANG_RU = 'ru';
    public const LANG_HE = 'he';
    public const LANG_PT = 'pt';

    /**
     * @var string
     */
    private static $currentLang;

    /**
     * Determine current language
     * @return string
     */
    public static function getCurrentLang(): string
    {
        if (self::$currentLang) {
            return self::$currentLang;
        }

        if (self::isRuRegion()) {
            return self::LANG_RU;
        }

        if (AppHelper::isCli()) {
            $result = self::LANG_RU;
        } elseif (self::isDebug()) {
            $result = self::LANG_EN;
        } else {
            $result = Yii::$app->request->get('lang');
            if (!$result) {
                $result = CookieHelper::get('lang');
            }
            if (!array_key_exists($result, self::getLangList(false))) {
                if (TextHelper::hasText(AppHelper::getFrontHost(), '.ru')) {
                    $result = self::LANG_RU;
                } else {
                    $result = self::LANG_EN;
                }
            }

            self::$currentLang = $result;
            CookieHelper::set('lang', $result);
        }
        return $result;
    }

    /**
     * Set current language
     * @param string $value
     */
    public static function setCurrentLang(string $value)
    {
        self::$currentLang = $value;
    }

    /**
     * Check is language is russian
     * @return bool
     */
    public static function isRuLang(): bool
    {
        return self::getCurrentLang() === self::LANG_RU;
    }

    public static function isRuRegion()
    {
        if (AppHelper::isCLI()) {
            $result = true;
        } else {
            $result = TextHelper::hasText(Yii::$app->request->hostInfo, 'apimonster.ru');
        }
        return $result;
    }

    /**
     * Get available languages
     * @return array
     */
    public static function getLangList($translate = true): array
    {
        $items = [
//            self::LANG_RU => 'Русский - RU',
            self::LANG_EN => 'Английский - EN',
            self::LANG_PT => 'Португальский - PT',
        ];
        return $translate ? Translate::translateArray($items) : $items;
    }

    /**
     * Check if language debug mode is set
     * @return bool
     */
    public static function isDebug(): bool
    {
        if (Yii::$app->params['translate']['debug']) {
            $debug = 1;
        } elseif (AppHelper::isCli()) {
            return false;
        } elseif (Yii::$app->request->referrer) {
            $urlData = parse_url(Yii::$app->request->referrer);
            $data = [];
            if (isset($urlData['query'])) {
                parse_str($urlData['query'], $data);
            }
            $debug = $data['translate_debug'] ?? 0;
        } else {
            $debug = Yii::$app->request->get('translate_debug');
        }
        return (bool)$debug;
    }

    public static function isShowHash(): bool
    {
        if (AppHelper::isCLI()) {
            return false;
        } else {
            return (int)Yii::$app->request->get('translate_show_hash') === 1;
        }
    }

    /**
     * Get currency code
     * @return string
     */
    public static function getCurrencyCode()
    {
        $lang = self::getCurrentLang();
        switch ($lang) {
            case 'en':
            case 'pt':
                return 'USD';
            case 'ru':
            default:
                return 'RUB';
        }
    }

    public static function detectLand($str)
    {
        $re = '/[а-яА-я]+/mu';
        preg_match_all($re, $str, $matches, PREG_SET_ORDER, 0);
        if (count($matches)) {
            $result = 'ru';
        } else {
            $result = 'en';
        }
        return $result;
    }
}