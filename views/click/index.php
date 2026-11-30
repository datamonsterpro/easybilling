<?php

use app\models\Click;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\ClickSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Clicks';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="click-index">

    <?php echo $this->render('_search', ['model' => $searchModel]); ?>

    <div style="font-size: 11px">
        <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'columns' => [
                        'id',
                        'customer_id',
                        'domain',
                        'path',
                        'params',
                        'module',
                        'controller',
                        'action',
                    //'day_created_at',
                    //'month_created_at',
                    //'year_created_at',
                        'created_at:datetime',
                ],
        ]); ?>
    </div>
</div>
