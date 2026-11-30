<?php

use yii\grid\GridView;
use app\models\EventQueue;
use app\components\ArrayHelper;

/** @var yii\web\View $this */
/** @var app\models\EventQueueSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Event Queues';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="event-queue-index">

    <?php echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'columns' => [
                    'id',
                    'customer_id',
                    'event_id' => [
                            'attribute' => 'event_id',
                            'value' => function ($model) {
                                return ArrayHelper::getValue(EventQueue::getEventList(), $model->event_id);
                            }
                    ],
                    'status_id' => [
                            'attribute' => 'status_id',
                            'value' => function ($model) {
                                return ArrayHelper::getValue(EventQueue::getStatusList(), $model->status_id);
                            }
                    ],
                    'created_at:datetime',
            ],
    ]); ?>


</div>
