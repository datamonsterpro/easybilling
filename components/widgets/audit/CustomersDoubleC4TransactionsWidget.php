<?php

namespace app\components\widgets\audit;

use app\components\common\AppWidget;
use app\components\helpers\DateHelper;
use app\models\Customer;

class CustomersDoubleC4TransactionsWidget extends AppWidget
{

    public function run()
    {
        $data = Customer::find()
            ->select('c.id as cid, c.email as email, c.balance as balance, COUNT(t.id) as c')
            ->from('customer c')
            ->leftJoin('transaction t', 'c.id = t.customer_id AND t.category_id = 4')
            ->andWhere(['>', 't.created_at', DateHelper::getFirstDayOfMonth(time())])
            ->andWhere(['c.project_id' => $this->projectId])
            ->andWhere(['>=', 't.amount_abs', 1000])
            ->groupBy('cid')
            ->having('c > 1')
            ->orderBy('c DESC')
            ->asArray()
            ->all();

        return $this->render('customersDoubleC4TransactionsWidget', ['data' => $data]);
    }

}