<?php

namespace app\components\widgets\audit;

use app\components\common\AppWidget;
use app\models\CustomerPromisedPayment;

class PromisedPaymentAuditWidget extends AppWidget
{

    public function run()
    {
        $data = CustomerPromisedPayment::find()
            ->select('customer_id, count(id) as c')
            ->where(
                [
                    'project_id' => $this->projectId,
                    'status_id' => CustomerPromisedPayment::STATUS_ID_NEW
                ]
            )
            ->asArray()
            ->groupBy('customer_id')
            ->having('c > 1')
            ->all();

        return $this->render('promisedPaymentAuditWidget', ['data' => $data]);
    }

}