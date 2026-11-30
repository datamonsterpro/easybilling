<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\ProductDiscount $model */

$this->title = 'Update Product Discount: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Product Discounts', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="product-discount-update">

    <?= $this->render('_form', [
            'model' => $model,
            'productList' => $productList
    ]) ?>

</div>
