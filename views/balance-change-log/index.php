<?php

use app\models\BalanceChangeLog;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\BalanceChangeLogSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Balance Change Logs';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="balance-change-log-index">

    <?php  echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            'id',
            'customer_id',
            'balance_new',
            'balance_prev',
            'created_at:datetime',
        ],
    ]); ?>


</div>
