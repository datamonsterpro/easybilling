<?php

use app\components\helpers\ArrayHelper;
use app\components\helpers\CurrencyHelper;
use app\components\Translate;
use yii\web\View;

/* @var $this View */
/* @var $data array */
/* @var $correction int */
?>

<h4><?= Translate::t('Сколько оплачивать') ?></h4>

<table class="table">
    <?php foreach ($data as $item): ?>
        <?php

        $class = ArrayHelper::getValue($item, 'class');

        ?>
        <tr class="<?= $class ?>">
            <th>
                <?= $item['title'] ?>
            </th>
            <td class="text-right">
                <?= $item['value'] ?>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<p>
    <small class="text-muted">
        <?= Translate::t('К сумме оплаты добавляется :correction, чтобы баланс точно был положительным после оплаты.', [
            'correction' => CurrencyHelper::format($correction)
        ]) ?>
        <?= Translate::t('При отрицательном или нулевом балансе сервис не работает.') ?>
    </small>
</p>

<p>
    <small class="text-muted"><?= Translate::t('История платежей') ?> &mdash;
        <a href="/billing/history/"><?= Translate::t('здесь') ?></a>.</small>
</p>