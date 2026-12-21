<?php

use yii\widgets\ActiveForm;
use app\components\widgets\FormButtonsWidget;

/** @var yii\web\View $this */
/** @var app\models\EmailEventUnfollowed $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="email-event-unfollowed-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'customer_id')->textInput() ?>

    <?= $form->field($model, 'event_id')->dropDownList($eventList) ?>

    <?= FormButtonsWidget::widget() ?>

    <?php ActiveForm::end(); ?>

</div>
