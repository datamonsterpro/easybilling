<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\EmailEvent $model */

$this->title = 'Update Email Event: ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Email Events', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="email-event-update">

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
