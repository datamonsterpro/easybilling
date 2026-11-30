<?php

use yii\helpers\Html;
use yii\grid\GridView;
use app\components\widgets\TableActionsWidget;
use app\models\EmailEvent;

/** @var yii\web\View $this */
/** @var app\models\EmailEventSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Email Events';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="email-event-index">

    <p>
        <?= Html::a('Create Email Event', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'columns' => [
                    'id',
                    'name',
                    'is_active:boolean',
                    'event_id' => [
                            'attribute' => 'event_id',
                            'value' => function ($model) {
                                return EmailEvent::getEventList()[$model->event_id];
                            }
                    ],
                    'title',
                //'body:ntext',
                    'day' => [
                            'attribute' => 'day',
                            'value' => function ($model) {
                                return EmailEvent::getDayList()[$model->day];
                            }
                    ],
                    'hour' => [
                            'attribute' => 'hour',
                            'value' => function ($model) {
                                return EmailEvent::getHourList()[$model->hour];
                            }
                    ],
                    'created_at:datetime',
                    'last_process_at:datetime',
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
