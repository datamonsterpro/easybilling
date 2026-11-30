<?php
/**
 * Created by PhpStorm.
 * User: aleksey
 * Date: 30.10.17
 * Time: 20:44
 */

namespace app\components\helpers;


use app\models\Project;
use app\models\User;
use GuzzleHttp\Psr7\Query;

class UtmHelper
{
    public  const CHECK_PARAMS_COUNT = 5;

    public static $utmList = [
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'utm_content',
        'utm_term',
    ];


    public static function decodeParam($str)
    {
        return urldecode(urldecode(urldecode($str)));
    }

    public static function addEmailMacros($url)
    {
        $urlData = parse_url(trim($url, '/'));
        if (!isset($urlData['path'])) {
            $urlData['path'] = null;
        }

        $params = [];
        if (isset($urlData['query'])) {
            $params = Query::parse($urlData['query']);
        }

        $params['utm_source'] = 'email';
        $params['utm_medium'] = 'email';
        $params['utm_campaign'] = date('Y_m_d');

        return urldecode($urlData['scheme'] . '://' . $urlData['host'] . rtrim($urlData['path'], '/') . '/?' . Query::build($params));
    }


    public static function addTelegramMacros($url)
    {
        $urlData = parse_url(trim($url, '/'));
        if (!isset($urlData['path'])) {
            $urlData['path'] = null;
        }

        $params = [];
        if (isset($urlData['query'])) {
            $params = Query::parse($urlData['query']);
        }

        $params['utm_source'] = 'telegram';
        $params['utm_medium'] = 'post';
        $params['utm_campaign'] = date('Y_m_d');

        return urldecode($urlData['scheme'] . '://' . $urlData['host'] . rtrim($urlData['path'], '/') . '/?' . Query::build($params));
    }

    public static function getHash($utmSource, $utmMedium, $utmCampaign, $utmContent, $utmTerm)
    {
        return md5(trim($utmSource) . '|' . trim($utmMedium) . '|' . trim($utmCampaign) . '|' . trim($utmContent) . '|' . trim($utmTerm));
    }

    public static function addUtm($url, $utmSource, $utmMedium, $utmCampaign = null, $utmContent = null, $utmTerm = null)
    {
        $params = [
            'utm_source' => $utmSource,
            'utm_medium' => $utmMedium,
            'utm_campaign' => $utmCampaign,
            'utm_content' => $utmContent,
            'utm_term' => $utmTerm,
        ];

        foreach ($params as $key => $value) {
            if ($value) {
                $params[$key] = str_replace('-', '_', $value);
            } else {
                unset($params[$key]);
            }
        }

        return $url . '?' . http_build_query($params);
    }

    public static function addSelfUtm($url)
    {
        $utmSource = 'apimonster';
        $utmMedium = isset(\Yii::$app->controller->id) ? \Yii::$app->controller->id : null;
        $utmCampaign = isset(\Yii::$app->controller->action->id) ? \Yii::$app->controller->action->id : null;
        $utmContent = !AppHelper::isCLI() && User::getCurrentUser() ? User::getCurrentUser()->customer_id : 'guest';
        $utmTerm = !AppHelper::isCLI() && Project::getCurrentProject() ? Project::getCurrentProject()->id : null;
        return self::addUtm($url, $utmSource, $utmMedium, $utmCampaign, $utmContent, $utmTerm);
    }
}
