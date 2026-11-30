<?php

use app\models\CustomerPromisedPayment;
use yii\helpers\Html;
use yii\grid\GridView;
use app\components\widgets\TableActionsWidget;
use Yii;

/** @var yii\web\View $this */
/** @var app\models\CustomerPromisedPaymentSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Customer Promised Payments';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="customer-promised-payment-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Customer Promised Payment', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'columns' => [
                    'id',
                    'customer_id',
                    'status_id',
                    'amount',
                    'expires_at:datetime',
                    'created_at:datetime',
                    'closed_at:datetime',
                    [
                            'value' => function ($model) {
                                return TableActionsWidget::widget([
                                        'model' => $model,
                                        'showEdit' => false,
                                        'showDelete' => false,
                                        'customs' => [
                                                [
                                                        'text' => 'Погасить досрочно',
                                                        'url' => Yii::$app->urlManager->createUrl(['customer-promised-payment/force-close', 'id' => $model->id]),
                                                        'options' => [
                                                                'class' => 'btn btn-info btn-sm',
                                                        ],
                                                        'disabled' => $model->status_id !== CustomerPromisedPayment::STATUS_ID_NEW,
                                                ]
                                        ]
                                ]);
                            },
                            'format' => 'raw'
                    ],
            ],
    ]); ?>


</div>
