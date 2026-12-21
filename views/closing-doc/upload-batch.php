<?php

use yii\widgets\ActiveForm;
use app\components\widgets\FormButtonsWidget;

/** @var yii\web\View $this */
/** @var app\models\ClosingDoc $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="closing-doc-form">

    <?php $form = ActiveForm::begin(); ?>


    <?= $form->field($model, 'monthAt')->dropDownList($monthList) ?>
    <?= $form->field($model, 'batch')->textarea(['rows' => 20]) ?>
    <?= FormButtonsWidget::widget() ?>

    <?php ActiveForm::end(); ?>

</div>
