<?php

namespace app\components\widgets\audit;

use app\components\common\AppWidget;
use app\models\Customer;
use app\models\Transaction;

class CustomersWithoutTransactionsC4Widget extends AppWidget
{

    public function run()
    {


        $data = $this->getData();
        $count = count($data);
        $data = array_slice($data, 0, 20);

        return $this->render('customersWithoutTransactionsC4', ['data' => $data, 'count' => $count]);
    }

    public function getData()
    {
        $data = Customer::find()
            ->select('c.id as cid, c.email as email, c.balance, c.created_at as created_at,  t.id')
            ->from('customer c')
            ->leftJoin('transaction t', 'c.id = t.customer_id AND t.category_id = :category_id', ['category_id' => Transaction::CATEGORY_ID_OUTGOING_SUBSCRIPTION])
            ->andWhere(['c.project_id' => $this->projectId])
            ->andWhere(['<=', 'c.created_at', (time() - 86400 * 31)])
            ->andWhere('t.id IS NULL')
            ->orderBy('c.balance DESC')
            ->asArray()
            ->all();
        return $data;
    }

}