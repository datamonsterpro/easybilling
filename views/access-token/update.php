<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\AccessToken $model */

$this->title = 'Update Access Token: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Access Tokens', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="access-token-update">

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
