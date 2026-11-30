<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\DocTemplate $model */

$this->title = 'Update Doc Template: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Doc Templates', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="doc-template-update">

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
