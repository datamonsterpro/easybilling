<?php

use yii\widgets\ActiveForm;
use app\components\widgets\SearchButtonsWidget;
use app\models\Transaction;
use app\components\helpers\ArrayHelper;

/** @var yii\web\View $this */
/** @var app\models\TransactionSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="transaction-search">

    <?php $form = ActiveForm::begin([
            'action' => ['index'],
            'method' => 'get',
    ]); ?>

    <div class="row">
        <div class="col-2">
            <?= $form->field($model, 'id') ?>
        </div>
        <div class="col-2">
            <?= $form->field($model, 'customer_id') ?>
        </div>
        <div class="col-2">
            <?= $form->field($model, 'amount') ?>
        </div>
        <div class="col-2">
            <?= $form->field($model, 'action_id')->dropDownList(ArrayHelper::addDropDownEmptyValue(Transaction::getActionList())) ?>
        </div>
        <div class="col-2">
            <?= $form->field($model, 'payment_type_id')->dropDownList(ArrayHelper::addDropDownEmptyValue(Transaction::getPaymentTypeList())) ?>
        </div>
    </div>

    <?= SearchButtonsWidget::widget(); ?>

    <?php ActiveForm::end(); ?>

</div>
