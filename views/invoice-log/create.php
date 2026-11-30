<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\InvoiceLog $model */

$this->title = 'Create Invoice Log';
$this->params['breadcrumbs'][] = ['label' => 'Invoice Logs', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="invoice-log-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
