<?php


use app\components\helpers\Html;
use app\models\Transaction;

?>

<h5>Дубли транзакций (списания подписок, категория 4)</h5>

<table class="table table-sm" style="font-size: 11px">
    <tr>
        <th>
            #
        </th>
        <th>
            Customer ID
        </th>
        <th>
            Email
        </th>
        <th>
            Balance
        </th>
        <th>
            Count
        </th>
        <th>
            Транзакции
        </th>
    </tr>
    <?php foreach ($data as $key => $item): ?>
        <tr>
            <td>
                <?= $key + 1 ?>
            </td>
            <td>
                <?= Html::a($item['cid'], Transaction::getCustomerUrl($item['cid'])) ?>
            </td>
            <td>
                <?= $item['email'] ?>
            </td>
            <td>
                <?= $item['balance'] ?>
            </td>
            <td>
                <?= $item['c'] ?>
            </td>
            <td>
                <?= Html::a('Транзакции', \app\models\Customer::getTransactionsUrl($item['cid'])) ?>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
