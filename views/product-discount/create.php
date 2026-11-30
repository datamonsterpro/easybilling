<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\ProductDiscount $model */

$this->title = 'Create Product Discount';
$this->params['breadcrumbs'][] = ['label' => 'Product Discounts', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="product-discount-create">

    <?= $this->render('_form', [
            'model' => $model,
            'productList' => $productList
    ]) ?>

</div>
