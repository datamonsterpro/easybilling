<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\EmailEventLog $model */

$this->title = 'Create Email Event Log';
$this->params['breadcrumbs'][] = ['label' => 'Email Event Logs', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="email-event-log-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
