<?php

?>

<h5>Дубли обещанных платежей</h5>

<table class="table table-sm" style="font-size: 11px">
    <tr>
        <th>
            Customer ID
        </th>
        <th>
            Открытые платежи
        </th>
    </tr>
    <?php foreach ($data as $item): ?>
        <tr>
            <td>
                <?= $item['customer_id'] ?>
            </td>
            <td>
                <?= $item['c'] ?>
            </td>
        </tr>
    <?php endforeach; ?>
</table>