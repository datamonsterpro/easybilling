<?php

use app\models\ApiRequestLog;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\ApiRequestLogSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Api Request Logs';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="api-request-log-index">

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'columns' => [
                    'id',
                    'customer_id',
                    'ip',
                    'duration',
                    'headers:ntext',
                    'url:ntext',
                    'body:ntext',
                    'http_code',
                    'created_at:datetime',
                    [
                            'class' => ActionColumn::className(),
                            'urlCreator' => function ($action, ApiRequestLog $model, $key, $index, $column) {
                                return Url::toRoute([$action, 'id' => $model->id]);
                            }
                    ],
            ],
    ]); ?>


</div>
