<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\EmailEvent $model */

$this->title = 'Create Email Event';
$this->params['breadcrumbs'][] = ['label' => 'Email Events', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="email-event-create">

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
