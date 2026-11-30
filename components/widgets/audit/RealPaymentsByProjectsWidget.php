<?php

namespace app\components\widgets\audit;

use app\assets\libs\AmChartsAsset;
use app\components\common\AppWidget;
use app\models\Project;
use app\models\Transaction;

class RealPaymentsByProjectsWidget extends AppWidget
{

    public function init()
    {
        AmChartsAsset::register($this->view);
        parent::init();
    }

    public function run()
    {
        $data = $this->getData();
        $projectList = Project::find()
            ->where(['user_id' => $this->userId])
            ->all();
        return $this->render("realPaymentsByProjectsWidget", ['data' => $data, 'projectList' => $projectList]);
    }

    private function getData()
    {
        $rows = Transaction::find()
            ->select(
                [
                    'sum(amount_abs) as amount',
                    'month_created_at',
                    'project_id',
                ]
            )
            ->andWhere(
                [
                    'user_id' => $this->userId,
                    'type_id' => Transaction::TYPE_ID_REAL,
                    'action_id' => Transaction::ACTION_ID_INCOME
                ]
            )
            ->andWhere(['>=', 'month_created_at', time() - 86400 * 366])
            ->andFilterWhere(['payment_type_id' => [Transaction::PAYMENT_TYPE_ID_CARD, Transaction::PAYMENT_TYPE_ID_CARD_TO_CARD, Transaction::PAYMENT_TYPE_ID_INVOICE]])
            ->groupBy('month_created_at, project_id')
            ->asArray()
            ->all();

        $result = [];
        foreach ($rows as $row) {
            $result[$row['month_created_at']][$row['project_id']] = round($row['amount']);
        }
        return $result;
    }

}