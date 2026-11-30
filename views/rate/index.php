<?php

use yii\helpers\Html;
use app\components\widgets\TableActionsWidget;
use app\components\common\AppGridView;

/** @var yii\web\View $this */
/** @var app\models\RateSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Rates';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="rate-index">

    <p>
        <?= Html::a('Создать тариф', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= AppGridView::widget([
            'dataProvider' => $dataProvider,
            'columns' => [
                    'id',
//            'user_id',
//            'project_id',
                    'product_id',
                    'name',
                    [
                            'attribute' => 'is_active',
                            'value' => function ($model) {
                                return $model->is_active ? 'Да' : 'Нет';
                            },
                            'contentOptions' => function ($model, $key, $index, $column) {
                                return $model->is_active ? ['class' => 'table-success'] : [];
                            },
                    ],
                    [
                            'attribute' => 'is_hidden',
                            'value' => function ($model) {
                                return $model->is_hidden ? 'Да' : 'Нет';
                            },
                            'contentOptions' => function ($model, $key, $index, $column) {
                                return $model->is_hidden ? ['class' => 'table-success'] : [];
                            },
                    ],
                    [
                            'attribute' => 'is_default',
                            'value' => function ($model) {
                                return $model->is_default ? 'Да' : 'Нет';
                            },
                            'contentOptions' => function ($model, $key, $index, $column) {
                                return $model->is_default ? ['class' => 'table-success'] : [];
                            },
                    ],
                    'code',
                    'cost',
                    'payment_period',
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
