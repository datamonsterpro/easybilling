<?php

use app\components\widgets\HelpWidget;

?>

<h3>Быстрый старт</h3>

<div style="font-size: 11px">
    Что нужно сделать
    <table class="table table-sm">
        <tr>
            <th>
                #
            </th>
            <th>
                Шаг
            </th>
            <th nowrap>
                Где настроить/смотреть
            </th>
            <th nowrap>
                Статус
            </th>
        </tr>
        <?php foreach ($data as $key => $item): ?>
            <?php if ($item['isVisible']): ?>
                <?php

                if ($item['isChecked']) {
                    $class = 'table-success';
                } else {
                    $class = 'table-danger';
                }

                ?>
                <tr class="<?= $class ?>">
                    <td>
                        <?= $key + 1 ?>.
                    </td>
                    <td>
                        <?= $item['task'] ?>
                    </td>
                    <td nowrap>
                        <?php if ($item['section']): ?>
                            <a href="<?= $item['section']['url'] ?>"><?= $item['section']['title'] ?></a>
                        <?php else: ?>
                            &mdash;
                        <?php endif; ?>
                    </td>
                    <td nowrap>
                        <?= $item['isChecked'] ? 'Готово' : 'Не готово' ?>
                        
                    </td>
                </tr>
            <?php endif; ?>
        <?php endforeach; ?>
    </table>
</div>

