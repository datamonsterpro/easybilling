<?php

use app\models\DocMacros;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\DocMacrosSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Doc Macros';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="doc-macros-index">

    <p>
        <?= Html::a('Создать', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'columns' => [
                    'id',
                    'name',
                    'code',
                    'default_value',
                    [
                            'class' => ActionColumn::className(),
                            'urlCreator' => function ($action, DocMacros $model, $key, $index, $column) {
                                return Url::toRoute([$action, 'id' => $model->id]);
                            }
                    ],
            ],
    ]); ?>

    <h4>Системные макросы</h4>

    <table class="table">
        <?php foreach (DocMacros::getSystemList() as $code => $name): ?>
            <tr>
                <td>
                    <code><?= $code ?></code>
                </td>
                <td>
                    <?= $name ?>
                </td>
            </tr>
        <?php endforeach; ?>

    </table>
</div>
