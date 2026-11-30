<?php

use app\models\Details;
use NumberToWords\NumberToWords;


$numberToWords = new NumberToWords();
$currencyTransformer = $numberToWords->getCurrencyTransformer('ru');

/**
 * @var Details $customer
 * @var Details $contractor
 * @var int $number
 * @var string $date
 * @var array $goods
 */
?>
<style>
    body {
        font-size: 12px;
    }

    table {
        width: 100%;
    }

    table td {
        padding: 5px;
    }

    table, table td {
        border: 1px solid black;
        border-collapse: collapse;
    }

    .no-border {
        border: none;
    }

    .no-border-td td {
        border: none;
    }

    .no-border-bottom {
        border-bottom: none;
    }

    .border-bottom {
        border-bottom: 1px solid black;
    }

    .no-wrap {
        white-space: nowrap;
    }
</style>


<div style="color: #0073b7">
    <h3>Важно:</h3>

    <p>
        Прием платежей обрабатывается автоматически, поэтому чтобы платеж проходил быстро и не терялся, придерживайтесь
        следующих рекомендаций:
    </p>

    <ol>
        <li>
            В качестве названия платежа укажите: <strong> "Оплата по счету №<?= $number; ?> от <?= $date; ?>"</strong>.
            Важен номер счета.
        </li>
        <li>
            Не объединяйте несколько счетов в один. 1 аккаунт - 1 счет - 1 оплата, 2 аккаунта - 2 счета - 2 оплаты.
        </li>
        <li>
            Закрывающие документы за прошлый месяц формируются автоматически до 15 числа текущего месяца. Доступны в
            разделе <strong>Баланс/Закрывающие документы</strong>.
        </li>
        <li>
            По вопросам, связанным с бухгалтерией, пишите на
            <strong> <?= Yii::$app->params['accountingEmail'] ?></strong>.
        </li>
    </ol>
</div>


<hr>

<?= $contractor->company_name; ?>
<br/>
<br/>
Москва
<br/>
<br/>

<table class="no-border">
    <tr>
        <td colspan="4" rowspan="2" class="no-border-bottom">
            <?= $contractor->bank_name; ?>
            <p>
                <small>Банк получателя</small>
            </p>
        </td>
        <td>БИК</td>
        <td><?= $contractor->bank_bik; ?></td>
    </tr>
    <tr>
        <td>Сч. №</td>
        <td class="no-wrap"><?= $contractor->bank_ks; ?></td>
    </tr>
    <tr>
        <td>ИНН</td>
        <td><?= $contractor->details_inn; ?></td>
        <td>КПП</td>
        <td><?= $contractor->details_kpp; ?></td>
        <td rowspan="2">Сч. №</td>
        <td class="no-wrap" rowspan="2"><?= $contractor->bank_rs; ?></td>
    </tr>
    <tr>
        <td colspan="4">
            <?= $contractor->company_name; ?><br/>
            <small>Получатель</small>
        </td>
    </tr>
</table>

<h2 style="text-align: center;">Счёт на оплату № <?= $number; ?> от <?= $date; ?></h2>

Поставщик: <?= $contractor->company_name; ?><br/>
Покупатель: <?= $customer->company_name; ?>, ИНН <?= $customer->details_inn; ?>, КПП <?= $customer->details_kpp; ?><br/>
<br/>


<?php
$count = 1;
$total = 0;
?>
<table class="no-border">
    <tr>
        <td>№</td>
        <td>Товары (работы, услуги)</td>
        <td>Кол-во</td>
        <td>Ед.</td>
        <td>Цена</td>
        <td>Сумма</td>
    </tr>
    <?php foreach ($goods as $good) { ?>
        <tr>
            <td><?= $count++; ?></td>
            <td><?= $good['name']; ?></td>
            <td style="text-align: right"><?= $good['amount']; ?></td>
            <td style="text-align: right"><?= $good['units']; ?></td>
            <td style="text-align: right"><?= $good['price']; ?></td>
            <td style="text-align: right"><?= $good['total']; ?></td>
        </tr>
        <?php $total += $good['total']; ?>
    <?php } ?>
    <tr class="no-border">
        <td class="no-border" colspan="6">&nbsp;</td>
    </tr>
    <tr class="no-border no-border-td">
        <td colspan="3"></td>
        <td colspan="2"><b>Итого к оплате:</b></td>
        <td style="text-align: right"><b><?= sprintf('%.2f', $total); ?></b></td>
    </tr>
    <tr class="no-border no-border-td">
        <td colspan="3"></td>
        <td colspan="2">В том числе НДС:</td>
        <td style="text-align: right">Без НДС</td>
    </tr>
</table>


<br/><br/>

Всего к оплате: <?= $currencyTransformer->toWords($total * 100, 'RUB') . (strpos($total, '.') === false ? ' 00 копеек' : ''); ?>
<hr style="height: 3px; color: black;"/>
<br/>


<table class="no-border no-border-td">
    <tr>
        <td style="vertical-align: bottom">Поставщик</td>
        <td class="border-bottom" style="vertical-align: bottom"><?= $contractor->contact_position; ?></td>

        <td></td>
        <td><img src="<?= Yii::$app->params['images']['signature_small'] ?>" alt=""/></td>
        <td></td>
        <td style="vertical-align: bottom;"><?= $contractor->getContactNameFull(); ?></td>
    </tr>
    <tr>
        <td></td>
        <td style="border-top: 1px solid black;">
            <small>должность</small>
        </td>
        <td></td>
        <td style="border-top: 1px solid black;">
            <small>подпись</small>
        </td>
        <td></td>
        <td style="border-top: 1px solid black;">
            <small>расшифровка подписи</small>
        </td>
    </tr>
    <tr>
        <td colspan="6" style="text-align: right;">
            <strong>М.П.</strong> <img src="<?= Yii::$app->params['images']['stamp'] ?>" alt=""/>
        </td>
    </tr>
</table>



