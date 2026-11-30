<?php

namespace app\components\widgets\audit;

use app\components\common\AppWidget;
use app\models\Transaction;

class DoubleTransactionsByExIdWidget extends AppWidget
{

    public function run()
    {
        $data = $this->getData();
        return $this->render('doubleTransactionsByExIdWidget', ['data' => $data]);
    }

    public function getData()
    {
        $result = Transaction::find()
            ->select('external_transaction_id, COUNT(id) AS c')
            ->andWhere(['project_id' => $this->projectId])
            ->groupBy('external_transaction_id')
            ->having('c > 1')
            ->orderBy('c DESC')
            ->asArray()
            ->all();

        return $result;
    }

}