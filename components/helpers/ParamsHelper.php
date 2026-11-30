<?php

namespace app\components\helpers;

use Yii;
use yii\base\Exception;

class ParamsHelper
{
    /**
     * Get params value
     * @param string $key
     * @return mixed
     * @throws Exception
     */
    public static function getValue($key)
    {
        $result = ArrayHelper::getValue(Yii::$app->params, $key);

        if ($result === null) {
            throw new Exception('Значение для ' . $key . ' не найдено');
        }

        return $result;
    }

    /**
     * Get credentials value
     * @param string $key
     * @return mixed
     * @throws Exception
     */
    public static function getCredentialValue($key)
    {
        $result = ArrayHelper::getValue(Yii::$app->params['credentials'], $key);

        if ($result === null) {
            throw new Exception('Значение для ' . $key . ' не найдено');
        }

        return $result;
    }
}