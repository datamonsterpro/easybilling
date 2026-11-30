<?php

use app\models\CrmStatus;
use app\components\ArrayHelper;

?>

<table class="table table-bordered">
    <?php foreach ($data as $item): ?>
        <tr>
            <td>
                <?= ArrayHelper::getValue(CrmStatus::getStatusListByProject(1), $item['status_id']) ?>
            </td>
            <td class="text-end">
                <?= $item['c'] ?>
            </td>
        </tr>
    <?php endforeach; ?>
    <tr>
        <th>
            Всего
        </th>
        <th class="text-end">
            <?= ArrayHelper::getSumValue($data, 'c') ?>
        </th>
    </tr>
</table>
