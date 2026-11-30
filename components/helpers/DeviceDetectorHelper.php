<?php


namespace app\components\helpers;


use app\components\Cache;
use app\models\DeviceDetectorCache;
use Yii;

class DeviceDetectorHelper
{

    const DEVICE_TYPE_DESKTOP = 1;
    const DEVICE_TYPE_MOBILE = 2;
    const DEVICE_TYPE_TABLET = 2;
    const DEVICE_TYPE_OTHER = 10;

    public static function isMobile()
    {
        $result = (int)Yii::$app->request->get('is_mobile') === 1;
        if (!$result) {
            if (Yii::$app->request->userAgent) {
                $idx = Cache::getKey(Yii::$app->request->userAgent);
                $result = Cache::get($idx);
                if ($result === false) {
                    $data = DeviceDetectorCache::getData(Yii::$app->request->userAgent);
                    if ($data) {
                        $result = $data->is_mobile;
                        Cache::set($idx, $result, 86400);
                    }
                }
            }
        }
        return $result;
    }


}