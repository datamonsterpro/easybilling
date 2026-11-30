<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\BalanceChangeLog $model */

$this->title = 'Create Balance Change Log';
$this->params['breadcrumbs'][] = ['label' => 'Balance Change Logs', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="balance-change-log-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
