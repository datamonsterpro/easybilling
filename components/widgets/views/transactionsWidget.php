<?php

use app\components\Translate;
use yii\data\ActiveDataProvider;
use yii\grid\GridView;
use yii\web\View;

/* @var $this View */
/* @var $customerId int */
/* @var $dataProvider ActiveDataProvider */
?>

    <h4><?= Translate::t('Номер плательщика') ?> - <?= $customerId ?></h4>

<?= GridView::widget([
    'dataProvider' => $dataProvider,
    'columns' => [
        'id',
        [
            'attribute' => 'i_service',
            'contentOptions' => function ($model, $key, $index, $column) {
                $result = [];

                if ($model->isIncome()) {
                    $result['class'] = 'success';
                } else {
                    if ($model->charged_amount > 0) {
                        $result['class'] = 'danger';
                    } else {
                        $result['class'] = 'warning';
                    }
                }

                return $result;
            },
            'value' => function ($model) {
                if ($model->isIncome()) {
                    $result = Translate::t('Поступление');
                } else {
                    if ($model->charged_amount > 0) {
                        $result = Translate::t('Списание');
                    } else {
                        $result = Translate::t('Возврат');
                    }

                }
                return $result;
            }
        ],
        'bill_time:datetime',
        [
            'attribute' => 'charged_amount',
            'value' => function ($model) {
                return $model->charged_amount * -1;
            }
        ],
        [
            'attribute' => 'cld',
            'value' => function ($model) {
                $result = $model->cld;

                preg_match('/[А-Яа-яЁё\s-]+/u', $result, $matches);

                if ($matches) {
                    $preparedResult = trim($matches[0], " -");
                    $result = str_replace($preparedResult, Translate::t($preparedResult), $result);
                }

                if ($model->account_id) {
                    $result .= ' - ' . $model->account_id;
                }

                $result = html_entity_decode($result);

                $remove = ['<3.3.1>'];

                foreach ($remove as $item) {
                    $result = str_replace($item, '', $result);
                }

                if ($model->getComment()) {
                    $result .= ', ' . $model->getComment();
                }

                $result = strip_tags($result);

                return $result;
            }
        ],
    ],
]) ?>