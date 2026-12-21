<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\EmailEventUnfollowed $model */

$this->title = 'Create Email Event Unfollowed';
$this->params['breadcrumbs'][] = ['label' => 'Email Event Unfolloweds', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="email-event-unfollowed-create">

    <?= $this->render('_form', [
            'model' => $model,
            'eventList' => $eventList
    ]) ?>

</div>
