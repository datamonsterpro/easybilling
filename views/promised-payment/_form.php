<?php

use yii\widgets\ActiveForm;
use app\components\widgets\FormButtonsWidget;
use app\models\PromisedPayment;

/** @var yii\web\View $this */
/** @var app\models\PromisedPayment $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="promised-payment-form">

    <?php $form = ActiveForm::begin(); ?>


    <?= $form->field($model, 'name')->textInput() ?>

    <?= $form->field($model, 'period')->radioList(PromisedPayment::getPeriodList()) ?>
    <?= $form->field($model, 'transaction_min_period')->radioList(PromisedPayment::getTransactionMinPeriodList()) ?>

    <?= $form->field($model, 'amount_min')->textInput() ?>

    <?= $form->field($model, 'amount_max')->textInput() ?>

    <?= $form->field($model, 'is_active')->checkbox() ?>

    <?= FormButtonsWidget::widget() ?>

    <?php ActiveForm::end(); ?>

</div>
