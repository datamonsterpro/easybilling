<?php

namespace app\components\widgets\audit;

use app\components\common\AppWidget;
use app\models\Customer;
use app\models\CustomerPromisedPayment;

class CustomersWithoutSubscriptionWidget extends AppWidget
{

    public function run()
    {
        $data = Customer::find()
            ->select('c.id as cid, c.email as email, c.created_at as created_at,  s.id')
            ->from('customer c')
            ->leftJoin('subscription s', 'c.id = s.customer_id')
            ->andWhere(['c.project_id' => $this->projectId])
            ->andWhere('s.id IS NULL')
            ->asArray()
            ->all();

        return $this->render('customersWithoutSubscriptionWidget', ['data' => $data]);
    }

}