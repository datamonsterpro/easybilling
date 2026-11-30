<?php

namespace app\components\widgets\audit;

use app\components\common\AppWidget;
use app\components\helpers\DateHelper;
use app\models\Customer;

class NewCustomersWithBadTransactionsWidget extends AppWidget
{

    public function run()
    {
        $data = $this->getData();
        return $this->render('newCustomersWithBadTransactionsWidget', ['data' => $data]);
    }

    public function getData()
    {
        $result = Customer::find()
            ->andWhere(['project_id' => $this->projectId])
            ->andWhere(['>=', 'created_at', DateHelper::formatAsFrom(time() - 86400 * 30)])
            ->andWhere(['<>', 'balance', 0])
            ->andWhere(['<>', 'balance', 10])
            ->asArray()
            ->all();

        return $result;
    }

}