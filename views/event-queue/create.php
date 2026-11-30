<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\EventQueue $model */

$this->title = 'Create Event Queue';
$this->params['breadcrumbs'][] = ['label' => 'Event Queues', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="event-queue-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
