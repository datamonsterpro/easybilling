<?php

use yii\widgets\ActiveForm;
use app\components\widgets\FormButtonsWidget;
use app\models\Product;

/** @var yii\web\View $this */
/** @var app\models\Product $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="product-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'is_active')->checkbox() ?>
    <?= $form->field($model, 'is_default')->checkbox() ?>
    <?= $form->field($model, 'is_auto_create_instance')->checkbox() ?>

    <?= $form->field($model, 'purchase_type')->radioList(Product::getPurchaseTypeList()) ?>

    <?= $form->field($model, 'free_period')->radioList(Product::getFreePeriodList()) ?>

    <?= $form->field($model, 'cost')->textInput() ?>

    <?= FormButtonsWidget::widget() ?>

    <?php ActiveForm::end(); ?>

</div>
