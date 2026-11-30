<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Rate $model */

$this->title = 'Create Rate';
$this->params['breadcrumbs'][] = ['label' => 'Rates', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="rate-create">

    <?= $this->render('_form', [
        'model' => $model,
            'productList' => $productList
    ]) ?>

</div>
