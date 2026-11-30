<?php

?>

<h5>Дубли транзакций по external_transaction_id</h5>

<table class="table table-sm" style="font-size: 11px">
    <tr>
        <th>
            external_transaction_id
        </th>
        <th>
            c
        </th>
    </tr>
    <?php foreach ($data as $item): ?>
        <tr>
            <td>
                <?= $item['external_transaction_id'] ?>
            </td>
            <td>
                <?= $item['c'] ?>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
