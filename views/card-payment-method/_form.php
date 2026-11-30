<?php

use yii\widgets\ActiveForm;
use app\components\widgets\FormButtonsWidget;
use app\models\CardPaymentMethod;

/** @var yii\web\View $this */
/** @var app\models\CardPaymentMethod $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="card-payment-method-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'is_active')->checkbox() ?>

    <?= $form->field($model, 'service_id')->radioList(CardPaymentMethod::getServiceList()) ?>
    <?= $form->field($model, 'currency')->radioList(CardPaymentMethod::getCurrencyList()) ?>

    <?= $form->field($model, 'shop_id')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'token')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'redirect_url')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'payment_amount_min')->textInput(['maxlength' => true]) ?>

    <?= FormButtonsWidget::widget() ?>

    <?php ActiveForm::end(); ?>

</div>
