<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Rate $model */

$this->title = 'Update Rate: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Rates', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="rate-update">

    <?= $this->render('_form', [
            'model' => $model,
            'productList' => $productList
    ]) ?>

</div>
