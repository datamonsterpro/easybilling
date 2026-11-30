<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\EmailEventLog $model */

$this->title = 'Update Email Event Log: ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Email Event Logs', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="email-event-log-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
