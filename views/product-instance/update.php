<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\ProductInstance $model */

$this->title = 'Update Product Instance: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Product Instances', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="product-instance-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
