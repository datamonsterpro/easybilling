<?php

use app\models\SubscriptionChangeLog;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\SubscriptionChangeLogSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Subscription Change Logs';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="subscription-change-log-index">

    <?php  echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            'id',
//            'user_id',
//            'project_id',
            'customer_id',
            'action_id',
            'product_id',
            'product_instance_id',
            'rate_id',
            'created_at:datetime',
        ],
    ]); ?>


</div>
