<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\DocMacros $model */

$this->title = 'Create Doc Macros';
$this->params['breadcrumbs'][] = ['label' => 'Doc Macros', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="doc-macros-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
