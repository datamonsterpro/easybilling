<?php

use yii\widgets\ActiveForm;
use app\components\widgets\FormButtonsWidget;
use app\models\ProductDiscount;

/** @var yii\web\View $this */
/** @var app\models\ProductDiscount $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="product-discount-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'product_id')->radioList($productList) ?>

    <?= $form->field($model, 'period')->radioList(ProductDiscount::getPeriodList()) ?>

    <?= $form->field($model, 'discount')->radioList(ProductDiscount::getDiscountList()) ?>

    <?= $form->field($model, 'is_active')->checkbox() ?>

    <?= FormButtonsWidget::widget() ?>

    <?php ActiveForm::end(); ?>

</div>
