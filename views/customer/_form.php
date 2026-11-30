<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Customer $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="customer-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'user_id')->textInput() ?>

    <?= $form->field($model, 'project_id')->textInput() ?>

    <?= $form->field($model, 'external_id')->textInput() ?>

    <?= $form->field($model, 'contract_id')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'check_access_type_id')->textInput() ?>

    <?= $form->field($model, 'is_active')->textInput() ?>

    <?= $form->field($model, 'email')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'phone')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'tg_id')->textInput() ?>

    <?= $form->field($model, 'tg_username')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'max_id')->textInput() ?>

    <?= $form->field($model, 'max_username')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'balance')->textInput() ?>

    <?= $form->field($model, 'hash')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'day_created_at')->textInput() ?>

    <?= $form->field($model, 'week_created_at')->textInput() ?>

    <?= $form->field($model, 'month_created_at')->textInput() ?>

    <?= $form->field($model, 'year_created_at')->textInput() ?>

    <?= $form->field($model, 'last_visit_at')->textInput() ?>

    <?= $form->field($model, 'last_payment_at')->textInput() ?>

    <?= $form->field($model, 'created_at')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
