<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\DocMacros $model */

$this->title = 'Update Doc Macros: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Doc Macros', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="doc-macros-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
