<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\PaymentFormMethod $model */

$this->title = 'Update Payment Form Method: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Payment Form Methods', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="payment-form-method-update">

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
