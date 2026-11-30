<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\DocTemplate $model */

$this->title = 'Create Doc Template';
$this->params['breadcrumbs'][] = ['label' => 'Doc Templates', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="doc-template-create">

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
