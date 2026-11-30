<?php

use app\models\CardPaymentMethod;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\CardPaymentMethodSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Card Payment Methods';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="card-payment-method-index">

    <p>
        <?= Html::a('Create Card Payment Method', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            'id',
//            'user_id',
//            'project_id',
            'is_active:boolean',
            'service_id',
            'currency',
            'shop_id',
            //'token',
            'name',
            'created_at:datetime',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, CardPaymentMethod $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>


</div>
