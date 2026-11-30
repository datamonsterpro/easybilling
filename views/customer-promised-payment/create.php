<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\CustomerPromisedPayment $model */

$this->title = 'Create Customer Promised Payment';
$this->params['breadcrumbs'][] = ['label' => 'Customer Promised Payments', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="customer-promised-payment-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
