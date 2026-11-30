<?php
/**
 * Created by PhpStorm.
 * User: aleksey
 * Date: 17.02.18
 * Time: 21:08
 */

namespace app\components\helpers;

use Yii;
use yii\validators\UrlValidator;
use GuzzleHttp\Psr7\Query;


class UrlHelper
{

    public static function getAbsoluteUrl()
    {
        return str_replace('http://', 'https://', Yii::$app->request->absoluteUrl);
    }

    public static function addParam($url, $param, $value)
    {
        $params = self::getParams($url);
        $params[$param] = $value;
        $domain = self::getDomain($url, false);
        $path = self::getPath($url);
        $scheme = self::getScheme($url);
        $result = '';

        if ($scheme) {
            $result .= $scheme . '://';
        }

        if ($domain) {
            $result .= $domain;
        }

        if ($path) {
            $result .= $path;
        }

        $result .= '?' . Query::build($params);

        return $result;
    }

    public static function addAccessToken($url, $token)
    {
        return self::addParam($url, 'access-token', $token);
    }

    public static function getZone($url)
    {
        $domain = self::getDomain($url);
        $chunks = explode('.', $domain);
        $result = null;
        if ($chunks) {
            $result = $chunks[count($chunks) - 1];
        }
        return $result;
    }

    public static function getDomain($url, $usePath = true)
    {

        $url = trim($url);
        $data = parse_url($url);

        $result = isset($data['host']) ? $data['host'] : null;

        if (!$result && $usePath) {
            $result = isset($data['path']) ? $data['path'] : null;
        }

        $result = trim($result, '/');

        //вариант utmstat.com/bla
        if (TextHelper::hasText($result, '/')) {
            $chunks = ArrayHelper::safeExplode($result, '/');
            $result = ArrayHelper::getValue($chunks, 0);
        }

        return $result;
    }

    public static function createProdAbsoluteUrl($route)
    {
        $result = Yii::$app->params['prodHost'] . '/' . trim($route, '/');
        return $result;
    }

    public static function getPath($url)
    {
        $data = parse_url($url);
        $result = isset($data['path']) ? $data['path'] : '/';
        return $result;
    }

    public static function deleteParams($url)
    {
        $pos = strpos($url, '?');
        if ($pos > 0) {
            $url = substr($url, 0, $pos);
        }
        return $url;
    }

    public static function getScheme($url)
    {
        $data = parse_url($url);
        return isset($data['scheme']) ? $data['scheme'] : '';
    }

    public static function addHost($str)
    {
        if (!TextHelper::hasText($str, 'http')) {
            $result = Yii::$app->request->hostInfo . $str;
        } else {
            $result = $str;
        }
        return $result;
    }

    public static function decodeUrl($url)
    {
        return (string)urldecode($url);
    }

    public static function isSubDomains($host1, $host2)
    {
        $chunks1 = explode('.', $host1);
        $chunks1 = array_reverse($chunks1);
        $chunks2 = explode('.', $host2);
        $chunks2 = array_reverse($chunks2);

        $result = false;

        if (isset($chunks1[1]) && isset($chunks2[1])) {
            $v1 = $chunks1[0] . '.' . $chunks1[1];
            $v2 = $chunks2[0] . '.' . $chunks2[1];
            $result = $v1 == $v2;
        }
        return $result;
    }

    public static function getParams($url)
    {
        $result = [];

        $data = parse_url($url);
        if (isset($data['query'])) {
            $result = Query::parse($data['query']);
        }

        foreach ($result as $param => $value) {
            if (!$param) {
                unset($result[$param]);
            }
        }

        return $result;
    }

    public static function getModule($url)
    {
        $result = null;

        $data = parse_url($url);
        if (isset($data['path'])) {
            $chunks = ArrayHelper::safeExplode($data['path'], '/');
            switch (count($chunks)) {
                case 3:
                    $result = $chunks[0];
                    break;
            }
        }
        return $result;
    }

    public static function getController($url)
    {
        $result = null;

        $data = parse_url($url);
        if (isset($data['path'])) {
            $chunks = ArrayHelper::safeExplode($data['path'], '/');
            switch (count($chunks)) {
                case 1:
                case 2:
                    $result = $chunks[0];
                    break;
                case 3:
                    $result = $chunks[1];
                    break;
            }
        }
        return $result;
    }

    public static function getAction($url)
    {
        $result = null;

        $data = parse_url($url);
        if (isset($data['path'])) {
            $chunks = ArrayHelper::safeExplode($data['path'], '/');
            switch (count($chunks)) {
                case 1:
                case 2:
                    $result = $chunks[1];
                    break;
                case 3:
                    $result = $chunks[2];
                    break;
            }
        }
        return $result;
    }

    public static function removeAdLabels($url)
    {
        $exclude = [
            'utm_source',
            'utm_medium',
            'utm_campaign',
            'utm_content',
            'utm_term',
            'utmstat',
            'yclid',
            'admitad_uid',
            'tagtag_uid',
            '_openstat',
            'ymclid',
            'offer',
            'gclid'
        ];
        $data = parse_url($url);

        $params = [];
        if (isset($data['query'])) {
            $params = Query::parse($data['query']);
            foreach ($exclude as $item) {
                if (isset($params[$item])) {
                    unset($params[$item]);
                }
            }
        }

        $query = Query::build($params);

        $path = null;
        if (isset($data['path'])) {
            $path = $data['path'];
        }

        $result = $data['scheme'] . '://' . $data['host'] . $path . ($query ? '?' . $query : null);
        $result = urlencode($result);
        return $result;
    }

    public static function isValidUrl($url)
    {
        $validator = new UrlValidator();
        $result = $validator->validate($url);
        return $result;
    }

    public static function buildUrl($params)
    {
        $result = Yii::$app->urlManager->createUrl($params);
        return $result;
    }

}