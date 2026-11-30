<?php

use yii\widgets\ActiveForm;
use app\components\widgets\SearchButtonsWidget;

/** @var yii\web\View $this */
/** @var app\models\SubscriptionChangeLogSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="subscription-change-log-search">

    <?php $form = ActiveForm::begin([
            'action' => ['index'],
            'method' => 'get',
    ]); ?>

    <div class="row">
        <div class="col-6">
            <?= $form->field($model, 'customer_id') ?>
        </div>

    </div>


    <?= SearchButtonsWidget::widget([]) ?>

    <?php ActiveForm::end(); ?>

</div>
