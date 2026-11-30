<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\components\widgets\SearchButtonsWidget;

/** @var yii\web\View $this */
/** @var app\models\CustomerSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="customer-search">

    <?php $form = ActiveForm::begin([
            'action' => ['index'],
            'method' => 'get',
    ]); ?>

    <div class="row">
        <div class="col-2">
            <?= $form->field($model, 'id') ?>
        </div>
        <div class="col-2">
            <?= $form->field($model, 'external_id') ?>
        </div>
        <div class="col-2">
            <?= $form->field($model, 'contract_id') ?>
        </div>
        <div class="col-2">
            <?= $form->field($model, 'email') ?>
        </div>
        <div class="col-2">
            <?= $form->field($model, 'phone') ?>
        </div>
    </div>

    <?= SearchButtonsWidget::widget() ?>

    <?php ActiveForm::end(); ?>

</div>
