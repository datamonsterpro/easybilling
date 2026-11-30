<?php

use app\models\Product;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use app\components\common\AppGridView;

/** @var yii\web\View $this */
/** @var app\models\ProductSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Products';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="product-index">

    <p>
        <?= Html::a('Создать продукт', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= AppGridView::widget([
            'dataProvider' => $dataProvider,
            'columns' => [
                    'id',
//            'user_id',
//            'project_id',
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
                            'attribute' => 'is_default',
                            'value' => function ($model) {
                                return $model->is_default ? 'Да' : 'Нет';
                            },
                            'contentOptions' => function ($model, $key, $index, $column) {
                                return $model->is_default ? ['class' => 'table-success'] : [];
                            },
                    ],
                    'is_auto_create_instance:boolean',
                //'code',
                    'purchase_type',
                    'free_period',
                    'cost',
                    'created_at:datetime',
                    [
                            'class' => ActionColumn::className(),
                            'urlCreator' => function ($action, Product $model, $key, $index, $column) {
                                return Url::toRoute([$action, 'id' => $model->id]);
                            }
                    ],
            ],
    ]); ?>


</div>
