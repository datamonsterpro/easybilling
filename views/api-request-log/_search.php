<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\ApiRequestLogSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="api-request-log-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'user_id') ?>

    <?= $form->field($model, 'project_id') ?>

    <?= $form->field($model, 'customer_id') ?>

    <?= $form->field($model, 'ip') ?>

    <?php // echo $form->field($model, 'headers') ?>

    <?php // echo $form->field($model, 'url') ?>

    <?php // echo $form->field($model, 'body') ?>

    <?php // echo $form->field($model, 'http_code') ?>

    <?php // echo $form->field($model, 'created_at') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
