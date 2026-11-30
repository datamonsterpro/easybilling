<?php

use app\components\Translate;
use yii\data\ActiveDataProvider;
use yii\grid\GridView;
use yii\grid\SerialColumn;
use yii\web\View;

/* @var $this View */
/* @var $dataProvider ActiveDataProvider */
/* @var $userId int */
?>

<div class="alert alert-info" role="alert" style="font-size: 11px">
    <p>
        <?= Translate::t('Если вы хотите поставить использование сервиса на паузу, чтобы не списывались средства с баланса - поставьте Тариф 1 (Пауза).') ?>
    </p>

    <p>
        <?= Translate::t('В любом случае, если вы перестанете пользоваться сервисом и уйдете в минус - мы не будем требовать оплаты долга и ничего не спишем с карты (если вы не включили автоплатеж). Наоборот - простим долг и обнулим баланс когда вы вернетесь.') ?>
    </p>


</div>

<div style="font-size: 10px">
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'rowOptions' => function ($model) use ($userId) {
            $class = null;

            if ($model->isRecommendedRate($userId)) {
                $class = 'table-success';
            }

            if ($model->isCurrentRate($userId)) {
                $class = 'table-info';
            }

            if ($model->isSetIn($userId)) {
                $class = 'table-warning';
            }

            return ['class' => $class];
        },
        'summary' => '',
        'columns' => [
            ['class' => SerialColumn::class],
//            'id',
//            'code',
//            'is_active',
            'title:translate',
            [
                'attribute' => 'records_limit',
                'contentOptions' => ['class' => 'text-right']
            ],
            [
                'attribute' => 'has_api',
                'contentOptions' => ['class' => 'text-right']
            ],
//            'bundle_setup_count',
//            'extend_integration_price',
            [
                'attribute' => 'price',
                'contentOptions' => ['class' => 'text-right'],
//            'visible' => Yii::$app->user->identity->isRuRegion()
            ],
            [
                'label' => Translate::t('Комментарий'),
                'contentOptions' => ['style' => 'max-width:200px'],
                'value' => function ($model) use ($userId) {
                    return '<small>' . $model->getSelectComment($userId) . '</small>';
                },
                'format' => 'raw'
            ],
//            'created_at',
            [
                'value' => function ($model) use ($userId) {
                    $url = '/rate/set?id=' . $model->id;
                    if ($model->canSetup($userId)) {
                        $content = '<a href="' . $url . '" class="btn btn-success btn-sm">' . Translate::t('Установить') . '</a>';
                    } else {
                        $content = '<button class="btn btn-success btn-sm" disabled>' . Translate::t('Установить') . '</button>';
                    }
                    return $content;
                },
                'format' => 'raw'
            ]
        ],
    ]) ?>
</div>