<?php

use app\components\helpers\CurrencyHelper;

/**
 * @var $models \app\models\Discount[]
 */
?>

<table class="table table-bordered">
    <tr>
        <th>
            <?= t('Скидка') ?>
        </th>
        <th>
            <?= t('Экономия в месяц') ?>
        </th>
        <th>
            <?= t('Действует до') ?>
        </th>
    </tr>
    <?php foreach ($models as $model): ?>
        <tr>
            <td class="text-right">
                <?= $model->discount_percent ?> %
            </td>
            <td class="text-right">
                <?= CurrencyHelper::format($model->discount_amount) ?>
            </td>
            <td class="text-right">
                <?= date('Y-m', $model->until_month_at) ?>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
