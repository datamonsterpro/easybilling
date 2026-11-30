<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\InvoiceLog $model */

$this->title = 'Update Invoice Log: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Invoice Logs', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="invoice-log-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
