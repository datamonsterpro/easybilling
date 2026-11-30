<?php

use app\components\helpers\DateHelper;

?>

<h5>Клиенты без транзакций (списания подписок, категория 4)</h5>

<p>
    Всего: <?= $count ?>
</p>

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
    </tr>
    <?php foreach ($data as $item): ?>
        <tr>
            <td>
                <?= $item['cid'] ?>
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
        </tr>
    <?php endforeach; ?>
</table>
