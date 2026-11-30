<?php

use app\models\ProductInstance;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\ProductInstanceSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Product Instances';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="product-instance-index">

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            'id',
//            'user_id',
//            'project_id',
            'product_id',
            'is_auto_created',
            'customer_id',
            'customer_id',
            'external_id',
            'code',
            'name',
            'description',
            'created_at:datetime',
        ],
    ]); ?>


</div>
