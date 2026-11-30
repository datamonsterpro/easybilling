<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\CardPaymentMethod $model */

$this->title = 'Update Card Payment Method: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Card Payment Methods', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="card-payment-method-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
