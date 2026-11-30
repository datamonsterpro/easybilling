<?php

use yii\widgets\ActiveForm;
use app\components\widgets\FormButtonsWidget;

/** @var yii\web\View $this */
/** @var app\models\AccessToken $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="access-token-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'is_active')->checkbox() ?>

    <?= FormButtonsWidget::widget([]) ?>

    <?php ActiveForm::end(); ?>

</div>
