<?php

namespace app\components\widgets\audit;

use app\components\common\AppWidget;
use app\models\Customer;

class CustomersWithBiggestBalanceWidget extends ApPWidget
{

    public function run()
    {
        $data = Customer::find()
            ->andWhere(['project_id' => $this->projectId])
            ->andWhere(['<=', 'created_at', (time() - 86400 * 31)])
            ->orderBy('balance DESC')
            ->asArray()
            ->limit(100)
            ->all();
        return $this->render('customersWithBiggestBalanceWidget', ['data' => $data]);
    }

}