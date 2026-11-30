<?php

use app\models\Rate;
use yii\widgets\ActiveForm;
use app\components\widgets\FormButtonsWidget;

/** @var yii\web\View $this */
/** @var app\models\Rate $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="rate-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'product_id')->radioList($productList) ?>

    <?= $form->field($model, 'is_active')->checkbox() ?>

    <?= $form->field($model, 'is_hidden')->checkbox() ?>

    <?= $form->field($model, 'is_default')->checkbox() ?>

    <?= $form->field($model, 'cost')->textInput() ?>

    <?= $form->field($model, 'payment_period')->radioList(Rate::getPaymentPeriodList()) ?>

    <?= FormButtonsWidget::widget() ?>

    <?php ActiveForm::end(); ?>

</div>
