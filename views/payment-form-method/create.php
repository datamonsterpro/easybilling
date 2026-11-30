<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\PaymentFormMethod $model */

$this->title = 'Create Payment Form Method';
$this->params['breadcrumbs'][] = ['label' => 'Payment Form Methods', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="payment-form-method-create">
    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
