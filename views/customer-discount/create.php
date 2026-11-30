<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\CustomerDiscount $model */

$this->title = 'Create Customer Discount';
$this->params['breadcrumbs'][] = ['label' => 'Customer Discounts', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="customer-discount-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
