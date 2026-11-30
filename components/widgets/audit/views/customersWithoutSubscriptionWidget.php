<?php

use app\components\helpers\DateHelper;

?>

<h5>Клиенты без подписок</h5>

<table class="table table-sm" style="font-size: 11px">
    <tr>
        <th>
            Customer ID
        </th>
        <th>
            Email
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
                <?= DateHelper::formatAsTrace($item['created_at']) ?>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
