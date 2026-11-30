<?php

use app\models\Transaction;
use yii\grid\GridView;
use app\components\widgets\TableActionsWidget;

/** @var yii\web\View $this */
/** @var app\models\TransactionSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Transactions';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="transaction-index">

    <?php echo $this->render('_search', ['model' => $searchModel]); ?>

    <div style="font-size: 11px">
        <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'tableOptions' => [
                        'class' => 'table table-sm'
                ],
                'rowOptions' => function ($model, $key, $index, $grid) {
                    $params = [];
                    $class = null;

                    /**
                     * @var $model Transaction
                     */
                    switch ($model->action_id) {
                        case Transaction::ACTION_ID_INCOME:
                            if ($model->payment_type_id === Transaction::PAYMENT_TYPE_ID_SYSTEM) {
                                $class = 'table-warning';
                            } else {
                                $class = 'table-success';
                            }
                            break;
                        case Transaction::ACTION_ID_OUTGOING:
                            $class = 'table-danger';
                            break;
                    }

                    if ($class) {
                        $params['class'] = $class;
                    }

                    return $params;
                },
                'columns' => [
                        'id',
//            'user_id',
//            'project_id',
                        'customer_id',
                        'product_id' => [
                                'attribute' => 'product_id',
                                'value' => function ($model) {
                                    return $model->product ? ($model->product->id . ' ' . $model->product->name) : null;
                                }
                        ],
                        'rate_id' => [
                                'attribute' => 'rate_id',
                                'value' => function ($model) {
                                    return $model->rate ? ($model->rate->id . ' ' . $model->rate->name) : null;
                                }
                        ],
                        'category_id' => [
                                'attribute' => 'category_id',
                                'value' => function ($model) {
                                    return Transaction::getCategoryList()[$model->category_id];
                                }
                        ],
                        'type_id' => [
                                'attribute' => 'type_id',
                                'value' => function ($model) {
                                    return Transaction::getTypeList()[$model->type_id];
                                }
                        ],
                        'action_id' => [
                                'attribute' => 'action_id',
                                'value' => function ($model) {
                                    return Transaction::getActionList()[$model->action_id];
                                }
                        ],
                        'payment_type_id' => [
                                'attribute' => 'payment_type_id',
                                'value' => function ($model) {
                                    return $model->payment_type_id ? Transaction::getPaymentTypeList()[$model->payment_type_id] : null;
                                }
                        ],
                        'external_transaction_id',
                        'customer_discount_id',
                        'customer_promised_payment_id',
                        'comment',
                        'amount',
                        'created_at:datetime',
                        [
//                'contentOptions' => ['nowrap' => 1],
                                'value' => function ($model) {
                                    return TableActionsWidget::widget([
                                            'model' => $model,
                                            'showDelete' => true,
                                            'showEdit' => false,
                                            'customs' => [
                                                    [
                                                            'text' => 'Отменить',
                                                            'options' => [
                                                                    'class' => 'btn btn-info btn-sm',
                                                            ],
                                                            'url' => Yii::$app->urlManager->createUrl(['transaction/cancel', 'id' => $model->id]),
                                                    ],
                                            ]
                                    ]);
                                },
                                'format' => 'raw'
                        ],
                ],
        ]); ?>


    </div>
</div>
