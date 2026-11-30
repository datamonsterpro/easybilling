<?php

use yii\grid\GridView;
use app\components\widgets\TableActionsWidget;

/** @var yii\web\View $this */
/** @var app\models\CustomerSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Customers';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="customer-index">

    <?php echo $this->render('_search', ['model' => $searchModel]); ?>

    <div style="font-size: 11px">
        <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'tableOptions' => [
                        'class' => 'table table-sm'
                ],
                'columns' => [
                        'id',
//            'user_id',
//            'project_id',
                        'external_id',
                        'contract_id',
//            'check_access_type_id',
                        'is_active:boolean',
                        'email:email',
                        'phone',
                        'tg_id',
                        'tg_username',
//            'max_id',
//            'max_username',
                        'balance',
//            'hash',
//            'day_created_at',
//            'week_created_at',
//            'month_created_at:datetime',
//            'year_created_at:datetime',
//            'last_visit_at:datetime',
//            'last_payment_at:datetime',
                        'created_at:datetime',
                        [
//                'contentOptions' => ['nowrap' => 1],
                                'value' => function ($model) {
                                    return TableActionsWidget::widget([
                                            'model' => $model,
                                            'customs' => [
                                                    [
                                                            'text' => 'Транзакции',
                                                            'options' => [
                                                                    'class' => 'btn btn-info btn-sm',
                                                            ],
                                                            'url' => Yii::$app->urlManager->createUrl(\app\models\Customer::getTransactionsUrl($model->id)),
                                                    ]
                                            ]
                                    ]);
                                },
                                'format' => 'raw'
                        ],
                ],
        ]); ?>
    </div>


</div>
