<?php

use yii\helpers\Html;
use yii\grid\GridView;
use app\components\widgets\TableActionsWidget;

/** @var yii\web\View $this */
/** @var app\models\EmailEventUnfollowedSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Email Event Unfolloweds';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="email-event-unfollowed-index">

    <p>
        <?= Html::a('Создать', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php  echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            'id',
            'customer_id',
            'event.name',
            'created_at:datetime',
                [
//                'contentOptions' => ['nowrap' => 1],
                        'value' => function ($model) {
                            return TableActionsWidget::widget([
                                    'model' => $model,
                            ]);
                        },
                        'format' => 'raw'
                ],
        ],
    ]); ?>


</div>
