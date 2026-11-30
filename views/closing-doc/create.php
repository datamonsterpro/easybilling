<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\ClosingDoc $model */

$this->title = 'Create Closing Doc';
$this->params['breadcrumbs'][] = ['label' => 'Closing Docs', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="closing-doc-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
