<?php

use yii\helpers\Html;
use yii\grid\GridView;
use app\components\widgets\TableActionsWidget;

/** @var yii\web\View $this */
/** @var app\models\ProductDiscountSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Product Discounts';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="product-discount-index">

    <p>
        <?= Html::a('Create Product Discount', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'columns' => [
                    'id',
                    'product.name',
                    'is_active:boolean',
                    'period',
                    'discount',
                    [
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
