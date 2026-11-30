<?php

use app\components\helpers\DateHelper;

?>

<h4>Клиенты на бесплатном периоде с положительным балансом</h4>

<table class="table table-sm">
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
        </tr>
    <?php endforeach; ?>
</table>
