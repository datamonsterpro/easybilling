<?php

use app\components\helpers\DateHelper;
use app\components\helpers\Html;

?>

<h5>Клиенты с наибольшим балансом</h5>


<table class="table table-sm" style="font-size: 11px">
    <tr>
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
            Created At
        </th>
        <th>
            Транзакции
        </th>
    </tr>
    <?php foreach ($data as $item): ?>
        <tr>
            <td>
                <?= $item['id'] ?>
            </td>
            <td>
                <?= $item['email'] ?>
            </td>
            <td>
                <?= $item['balance'] ?>
            </td>
            <td>
                <?= DateHelper::formatAsTrace($item['created_at']) ?>
            </td>
            <td>
                <?= Html::a('Транзакции', \app\models\Customer::getTransactionsUrl($item['id'])) ?>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
