<?php

use app\components\Translate;
use app\components\widgets\TableActionsWidget;
use yii\grid\GridView;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $searchModel app\models\ProjectSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Translate::t('Проекты');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="project-index">

    <p>
        <?= Html::a(Translate::t('Создать проект'), ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'summary' => '',
        'columns' => [
            'id',
            'name',
//            'updated_at',
//            'created_at',
            [
                'value' => function ($model) {
                    return TableActionsWidget::widget([
                        'model' => $model,
                        'canDelete' => $model->canDelete()
                    ]);
                },
                'format' => 'raw'
            ],
        ],
    ]); ?>


</div>
