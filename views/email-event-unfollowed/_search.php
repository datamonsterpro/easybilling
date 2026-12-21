<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\components\widgets\SearchButtonsWidget;

/** @var yii\web\View $this */
/** @var app\models\EmailEventUnfollowedSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="email-event-unfollowed-search">

    <?php $form = ActiveForm::begin([
            'action' => ['index'],
            'method' => 'get',
    ]); ?>

    <div class="row">
        <div class="col-3">
            <?= $form->field($model, 'customer_id') ?>
        </div>
    </div>

    <?= SearchButtonsWidget::widget(); ?>

    <?php ActiveForm::end(); ?>

</div>
