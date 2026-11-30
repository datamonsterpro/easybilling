<?php

use yii\widgets\ActiveForm;
use app\components\widgets\FormButtonsWidget;
use app\models\EmailEvent;

/** @var yii\web\View $this */
/** @var app\models\EmailEvent $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="email-event-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'is_active')->checkbox() ?>

    <?= $form->field($model, 'event_id')->radioList(EmailEvent::getEventList()) ?>
    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'body')->textarea(['rows' => 6]) ?>

    <strong>Макросы</strong>
    <ul class="list-unstyled">
        <?php foreach (EmailEvent::getMacrosList() as $macro => $value): ?>
            <li><code><?= $macro ?></code> - <?= $value ?></li>
        <?php endforeach ?>
    </ul>

    <?= $form->field($model, 'webhook_url')->textInput(['maxlength' => true]) ?>

    <div class="row">
        <div class="col-4">
            <?= $form->field($model, 'day')->dropDownList(EmailEvent::getDayList()) ?>
        </div>
        <div class="col-4">
            <?= $form->field($model, 'hour')->dropDownList(EmailEvent::getHourList()) ?>
        </div>
        <div class="col-4">
            Время на сервере: <code><?= date('Y-m-d H:i:s') ?></code>
        </div>
    </div>

    <?= $form->field($model, 'limit')->radioList(EmailEvent::getLimitList()) ?>
    <?= $form->field($model, 'test_customers_id')->textInput()->hint('Id через запятую') ?>

    <?= FormButtonsWidget::widget() ?>

    <?php ActiveForm::end(); ?>

</div>
