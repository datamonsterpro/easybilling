<?php

use yii\bootstrap5\Tabs;
use app\components\helpers\Html;

?>

<div class="row">
    <div class="col-10">
        <?= Tabs::widget(['items' => $items]); ?>
    </div>
    <div class="col-2 text-right">
        <?php if ($audienceId): ?>
            <?= Html::a('Удалить сегмент', ['/tg-stat-audience/delete', 'id' => $audienceId], ['class' => 'btn btn-danger btn-sm']) ?>
        <?php else: ?>
            <?= Html::button('Удалить сегмент', ['class' => 'btn btn-danger btn-sm', 'disabled' => true]) ?>
        <?php endif; ?>
    </div>
</div>