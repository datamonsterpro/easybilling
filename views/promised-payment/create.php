<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\PromisedPayment $model */

$this->title = 'Create Promised Payment';
$this->params['breadcrumbs'][] = ['label' => 'Promised Payments', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="promised-payment-create">

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
