<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\SubscriptionChangeLog $model */

$this->title = 'Create Subscription Change Log';
$this->params['breadcrumbs'][] = ['label' => 'Subscription Change Logs', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="subscription-change-log-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
