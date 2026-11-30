<?php

use app\components\Translate;

/* @var $this yii\web\View */
/* @var $model app\models\Project */

$this->title = Translate::t('Обновить проект') . ': ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => Translate::t('Проекты'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Translate::t('Изменить');
?>
<div class="project-update">
    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>
</div>
