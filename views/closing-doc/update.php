<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\ClosingDoc $model */

$this->title = 'Update Closing Doc: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Closing Docs', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="closing-doc-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
