<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\PromisedPayment $model */

$this->title = 'Update Promised Payment: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Promised Payments', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="promised-payment-update">

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
