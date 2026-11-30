<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\CustomerDiscount $model */

$this->title = 'Update Customer Discount: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Customer Discounts', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="customer-discount-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
