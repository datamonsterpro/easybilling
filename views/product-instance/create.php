<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\ProductInstance $model */

$this->title = 'Create Product Instance';
$this->params['breadcrumbs'][] = ['label' => 'Product Instances', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="product-instance-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
