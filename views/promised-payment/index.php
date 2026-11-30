<?php

use yii\helpers\Html;
use yii\grid\GridView;
use app\components\widgets\TableActionsWidget;

/** @var yii\web\View $this */
/** @var app\models\PromisedPaymentSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Promised Payments';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="promised-payment-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Promised Payment', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            'id',
            'is_active:boolean',
            'name',
            'period',
            'transaction_min_period',
            'amount_min',
            'amount_max',
                [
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
