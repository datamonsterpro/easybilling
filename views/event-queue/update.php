<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\EventQueue $model */

$this->title = 'Update Event Queue: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Event Queues', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="event-queue-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
