<?php

use yii\grid\GridView;
use app\models\EmailEvent;
use app\models\EmailEventLog;
use app\components\widgets\TableActionsWidget;

/** @var yii\web\View $this */
/** @var app\models\EmailEventLogSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Email Event Logs';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="email-event-log-index">

    <?php echo $this->render('_search', ['model' => $searchModel]); ?>
    <div style="font-size: 11px">
        <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'rowOptions' => function ($model, $key, $index, $grid) {
                    $params = [];
                    $class = null;

                    /**
                     * @var $model EmailEventLog;
                     */
                    switch ($model->status_id) {
                        case EmailEventLog::STATUS_ID_SUCCESS:
                            $class = 'table-success';
                            break;
                        case EmailEventLog::STATUS_ID_FAIL:
                            $class = 'table-danger';
                            break;
                        case EmailEventLog::STATUS_ID_IN_PROCESSING:
                            $class = 'table-warning';
                            break;
                        case EmailEventLog::STATUS_ID_UNFOLLOWED:
                            $class = 'table-active';
                            break;
                    }

                    if ($class) {
                        $params['class'] = $class;
                    }

                    return $params;
                },
                'columns' => [
                        'id',
                        'customer_id',
                        'email_event_id',
                        'event_id' => [
                                'attribute' => 'event_id',
                                'value' => function ($model) {
                                    return EmailEvent::getEventList()[$model->event_id];
                                }
                        ],
                        'to_email:email',
                        'title',
//            'body:ntext',
                    //'webhook_url:ntext',
                        'status_id' => [
                                'attribute' => 'status_id',
                                'value' => function ($model) {
                                    return \app\components\ArrayHelper::getValue(EmailEventLog::getStatusList(), $model->status_id);
                                }
                        ],
                    //'request_body:ntext',
                        'http_code',
                    //'http_error:ntext',
                    //'response_body:ntext',
                        'external_task_id',
                        'created_at:datetime',
                        'processed_at:datetime',
                        [
//                'contentOptions' => ['nowrap' => 1],
                                'value' => function ($model) {
                                    return TableActionsWidget::widget([
                                            'model' => $model,
                                            'canView' => true,
                                            'canDelete' => true,
                                            'canEdit' => false,
                                            'showEdit' => false
                                    ]);
                                },
                                'format' => 'raw'
                        ],
                ],
        ]); ?>


    </div>
</div>
