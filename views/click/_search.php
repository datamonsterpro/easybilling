<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\components\widgets\SearchButtonsWidget;

/** @var yii\web\View $this */
/** @var app\models\ClickSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="click-search">

    <?php $form = ActiveForm::begin([
            'action' => ['index'],
            'method' => 'get',
    ]); ?>


    <div class="row">
        <div class="col-3">
            <?= $form->field($model, 'customer_id') ?>
        </div>

    </div>


    <?php // echo $form->field($model, 'path') ?>

    <?php // echo $form->field($model, 'params') ?>

    <?php // echo $form->field($model, 'module') ?>

    <?php // echo $form->field($model, 'controller') ?>

    <?php // echo $form->field($model, 'action') ?>

    <?php // echo $form->field($model, 'day_created_at') ?>

    <?php // echo $form->field($model, 'month_created_at') ?>

    <?php // echo $form->field($model, 'year_created_at') ?>

    <?php // echo $form->field($model, 'created_at') ?>

    <?= SearchButtonsWidget::widget() ?>

    <?php ActiveForm::end(); ?>

</div>
