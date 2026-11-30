<?php

use yii\widgets\ActiveForm;
use app\components\widgets\FormButtonsWidget;

/** @var yii\web\View $this */
/** @var app\models\DocMacros $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="doc-macros-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'code')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'default_value')->textInput(['maxlength' => true]) ?>

    <?= FormButtonsWidget::widget([]) ?>

    <?php ActiveForm::end(); ?>

</div>
