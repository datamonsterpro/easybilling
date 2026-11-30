<?php

use yii\widgets\ActiveForm;
use app\components\widgets\FormButtonsWidget;
use app\models\DocTemplate;

/** @var yii\web\View $this */
/** @var app\models\DocTemplate $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="doc-template-form">

    <?php $form = ActiveForm::begin(); ?>


    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'filename_template')->textInput(['maxlength' => true])->hint('Например: invoice_{{invoice_id}}') ?>

    <?= $form->field($model, 'page_size')->radioList(['A4' => 'A4']) ?>
    <?= $form->field($model, 'type_id')->radioList(DocTemplate::getTypeList()) ?>

    <?= $form->field($model, 'content')->textarea(['rows' => 20]) ?>

    <?= FormButtonsWidget::widget(['customButtons' => [
            [
                    'url' => '/doc-template/preview?id=' . $model->id,
                    'content' => 'Предосмотр',
                    'options' => [
                            'class' => 'btn btn-primary',
                    ],
                    'enabled' => !$model->isNewRecord,
            ]
    ]]) ?>

    <?php ActiveForm::end(); ?>

</div>
