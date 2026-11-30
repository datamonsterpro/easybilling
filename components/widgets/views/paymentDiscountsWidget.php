<?php

use app\components\helpers\CurrencyHelper;
use app\components\Translate;
use app\models\Rate;
use yii\web\View;

/* @var $this View */
/* @var $plans array */
/* @var $rate Rate */
?>
<h5><?= Translate::t('Получите скидку') ?></h5>

<p>
    <?= Translate::t('Оплатите сервис на несколько месяцев') ?>
</p>
<div style="font-size: 11px">
    <table class="table table-sm">
        <tr>
            <th>
                <?= Translate::t('Период') ?>
            </th>
            <th>
                <?= Translate::t('Скидка') ?>
            </th>
            <th>
                <?= Translate::t('Без скидки') ?>
            </th>
            <th>
                <?= Translate::t('Со скидкой') ?>
            </th>
            <th>
                <?= Translate::t('Экономия') ?>
            </th>
            <th>

            </th>
        </tr>
        <?php foreach ($plans as $plan): ?>
            <tr>
                <?php
                $value = ceil($rate->price * $plan['months'] * (100 - $plan['discount']) / 100);
                $profit = $rate->price * $plan['months'] - $value;
                ?>
                <td>
                    <?= $plan['months'] ?> <?= Translate::t('мес.') ?>
                </td>
                <td>
                    <?= $plan['discount'] ?> %
                </td>
                <td>
                    <?= CurrencyHelper::format($rate->price * $plan['months']) ?>
                </td>
                <td>
                    <?= CurrencyHelper::format($value) ?>
                </td>
                <td>
                    <?= CurrencyHelper::format($profit) ?>
                </td>
                <td>
                    <a class="btn btn-link btn-sm rate-plan-item" href="#" data-amount="<?= $value ?>">
                        <?= Translate::t('Выбрать') ?>
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>


<div>
    <small class="text-muted">
        <?= Translate::t('Ваш тариф') ?>: <?= $rate->title ?>, <?= CurrencyHelper::format($rate->price) ?>
        / <?= Translate::t('мес.') ?>
    </small>
</div>