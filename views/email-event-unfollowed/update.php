<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\EmailEventUnfollowed $model */

$this->title = 'Update Email Event Unfollowed: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Email Event Unfolloweds', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="email-event-unfollowed-update">

    <?= $this->render('_form', [
            'model' => $model,
            'eventList' => $eventList
    ]) ?>

</div>
