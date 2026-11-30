<?php

use app\models\AccessToken;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\AccessTokenSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Access Tokens';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="access-token-index">

    <p>
        <?= Html::a('Создать токен', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'columns' => [
                    'id',
                    'name',
                    'is_active:boolean',
                    'token',
                    'created_at:datetime',
                    [
                            'class' => ActionColumn::className(),
                            'urlCreator' => function ($action, AccessToken $model, $key, $index, $column) {
                                return Url::toRoute([$action, 'id' => $model->id]);
                            }
                    ],
            ],
    ]); ?>


</div>
