<?php

use yii\helpers\Html;
use yii\grid\GridView;
use app\components\widgets\TableActionsWidget;

/** @var yii\web\View $this */
/** @var app\models\PaymentFormMethodSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Payment Form Methods';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="payment-form-method-index">

    <p>
        <?= Html::a('Create Payment Form Method', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'columns' => [
                    'id',
                    'name',
                    'is_active:boolean',
                    'type_id',
                    'card_payment_method_id',
                    'invoice_template_id',
                    'payment_amount_min',
                    'created_at:datetime',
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
