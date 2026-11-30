<?php

use yii\grid\GridView;
use app\components\widgets\TableActionsWidget;

/** @var yii\web\View $this */
/** @var app\models\SubscriptionSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Subscriptions';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="subscription-index">

    <?php  echo $this->render('_search', ['model' => $searchModel]); ?>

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
                        'customer_id',
                        'customer.email',
                        'product_id' => [
                                'attribute' => 'product_id',
                                'value' => function ($model) {
                                    return $model->product ? ($model->product->id . ' ' . $model->product->name) : null;
                                }
                        ],
                        'product_instance_id',
                        'rate_id' => [
                                'attribute' => 'rate_id',
                                'value' => function ($model) {
                                    return $model->rate ? ($model->rate->id . ' ' . $model->rate->name) : null;
                                }
                        ],
                        'is_free_period:boolean',
                        'free_period_end_date_at:datetime',
                        'free_period_processed_at:datetime',
                        'debiting_date_at:datetime',
                        'debiting_processed_at:datetime',
//            'closed_at',
//            'expires_at',
                        'created_at:datetime',
                        [
//                'contentOptions' => ['nowrap' => 1],
                                'value' => function ($model) {
                                    return TableActionsWidget::widget([
                                            'model' => $model,
                                    ]);
                                },
                                'format' => 'raw'
                        ],
                ],
        ]); ?>
    </div>
</div>
