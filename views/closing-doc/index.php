<?php

use app\models\ClosingDoc;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\ClosingDocSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Закрывающие документы';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="closing-doc-index">

    <p>
        <?= Html::a('Загрузить список', ['upload-batch'], ['class' => 'btn btn-info']) ?>
    </p>

    <?php  echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            'id',
//            'user_id',
//            'project_id',
            'customer_id',
            'type_id',
            'url:ntext',
            'date_at:datetime',
            'created_at:datetime',
//            [
//                'class' => ActionColumn::className(),
//                'urlCreator' => function ($action, ClosingDoc $model, $key, $index, $column) {
//                    return Url::toRoute([$action, 'id' => $model->id]);
//                 }
//            ],
        ],
    ]); ?>


</div>
