<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\ApiRequestLog $model */

$this->title = 'Update Api Request Log: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Api Request Logs', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="api-request-log-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
