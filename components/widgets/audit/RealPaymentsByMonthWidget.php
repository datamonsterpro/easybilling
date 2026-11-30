<?php

namespace app\components\widgets\audit;

use app\assets\libs\AmChartsAsset;
use app\components\common\AppWidget;
use app\models\Transaction;

class RealPaymentsByMonthWidget extends AppWidget
{

    public $paymentTypeId = null;

    public function init()
    {
        AmChartsAsset::register($this->view);
        parent::init();
    }

    public function run()
    {
        $data = $this->getData();
        $paymentTypeList = Transaction::getPaymentTypeList();
        return $this->render("realPaymentsByMonthWidget", ['data' => $data, 'paymentTypeList' => $paymentTypeList]);
    }

    private function getData()
    {
        $rows = Transaction::find()
            ->select(
                [
                    'sum(amount_abs) as amount',
                    'month_created_at',
                    'payment_type_id',
                ]
            )
            ->andWhere(
                [
                    'project_id' => $this->projectId,
                    'type_id' => Transaction::TYPE_ID_REAL,
                    'action_id' => Transaction::ACTION_ID_INCOME
                ]
            )
            ->andWhere(['>=', 'month_created_at', time() - 86400 * 366])
            ->andFilterWhere(['payment_type_id' => $this->paymentTypeId])
            ->groupBy('month_created_at, payment_type_id')
            ->asArray()
            ->all();

        $result = [];
        foreach ($rows as $row) {
            $result[$row['month_created_at']][$row['payment_type_id']] = round($row['amount']);
        }
        return $result;
    }

}