<?php

use yii\widgets\ActiveForm;
use app\components\widgets\SearchButtonsWidget;

/** @var yii\web\View $this */
/** @var app\models\BalanceChangeLogSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="balance-change-log-search">

    <?php $form = ActiveForm::begin([
            'action' => ['index'],
            'method' => 'get',
    ]); ?>

    <div class="row">
        <div class="col-3">
            <?= $form->field($model, 'customer_id') ?>
        </div>
    </div>

    <?= SearchButtonsWidget::widget() ?>

    <?php ActiveForm::end(); ?>

</div>
