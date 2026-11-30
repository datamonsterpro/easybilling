<?php

use app\models\CustomerDiscount;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\CustomerDiscountSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Customer Discounts';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="customer-discount-index">


    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'columns' => [
                    'id',
//            'user_id',
//            'project_id',
                    'customer_id',
                    'product_id',
                    'rate_id',
                    'discount_percent',
                    'discount_amount',
                    'expires_at:datetime',
                    'created_at:datetime',
            ],
    ]); ?>


</div>
