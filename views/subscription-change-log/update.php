<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\SubscriptionChangeLog $model */

$this->title = 'Update Subscription Change Log: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Subscription Change Logs', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="subscription-change-log-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
