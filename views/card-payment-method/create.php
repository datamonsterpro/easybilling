<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\CardPaymentMethod $model */

$this->title = 'Create Card Payment Method';
$this->params['breadcrumbs'][] = ['label' => 'Card Payment Methods', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="card-payment-method-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
