<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\EmailEventLog $model */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Email Event Logs', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="email-event-log-view">

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'customer_id',
            'email_event_id:email',
            'event_id',
            'to_email:email',
            'title',
            'body:ntext',
            'webhook_url:ntext',
            'status_id',
            'request_body:ntext',
            'http_code',
            'http_error:ntext',
            'response_body:ntext',
            'external_task_id',
            'created_at',
            'processed_at',
        ],
    ]) ?>

</div>
