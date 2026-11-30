<?php

namespace app\components\common;

use app\components\clickhouse\ActiveQuery;

class AppChModel extends AppModel
{

    public static function getDb()
    {
        return  \Yii::$app->clickhouse;
    }

    public static function find()
    {
        return \Yii::createObject(ActiveQuery::class, [static::class]);
    }

}