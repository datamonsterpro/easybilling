<?php

use app\models\DocTemplate;
use yii\widgets\ActiveForm;
use app\components\widgets\FormButtonsWidget;
use app\models\PaymentFormMethod;
use app\models\CardPaymentMethod;
use app\components\ArrayHelper;

/** @var yii\web\View $this */
/** @var app\models\PaymentFormMethod $model */
/** @var yii\widgets\ActiveForm $form */


$cardPaymentList = CardPaymentMethod::find()
        ->where(['project_id' => $model->project_id])
        ->asArray()
        ->all();

$cardPaymentList = ArrayHelper::map($cardPaymentList, 'id', 'name');

$docTemplateList = DocTemplate::find()
        ->where(['project_id' => $model->project_id])
        ->asArray()
        ->all();

$docTemplateList = ArrayHelper::map($docTemplateList, 'id', 'name');

?>

<div class="payment-form-method-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'is_active')->checkbox() ?>

    <?= $form->field($model, 'type_id')->radioList(PaymentFormMethod::getTypeList()) ?>

    <?= $form->field($model, 'card_payment_method_id')->radioList($cardPaymentList) ?>

    <?= $form->field($model, 'invoice_template_id')->radioList($docTemplateList) ?>

    <?= $form->field($model, 'order_id')->textInput() ?>

    <?= $form->field($model, 'payment_amount_min')->textInput() ?>

    <?= FormButtonsWidget::widget() ?>

    <?php ActiveForm::end(); ?>

</div>
