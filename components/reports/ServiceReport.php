<?php

namespace app\components\reports;

use app\models\Service;
use app\models\SiteServiceAssign;
use yii\db\Expression;

/**
 * Class ServiceReport
 * @package app\components\reports
 */
class ServiceReport
{
    /**
     * Get total count of services
     */
    public static function getTotal($categoryId = null)
    {
        $exclude = 46; //utmstat

        $result = Service::find()
            ->select(['name', new Expression('COUNT(*) as amount')])
            ->leftJoin(SiteServiceAssign::tableName(), Service::tableName() . '.id = ' . SiteServiceAssign::tableName() . '.service_id')
            ->andFilterWhere(['category_id' => $categoryId])
            ->andWhere(['<>', 'service.id', $exclude])
            ->groupBy('service_id')
            ->orderBy(['amount' => SORT_DESC])
            ->asArray()
            ->all();

        return $result;
    }


}