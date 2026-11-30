<?php

use yii\bootstrap5\Nav;

/**
 * @var array $items
 * @var string $class
 * @var array $leftItems
 * @var array $rightItems
 */

if ($leftItems) {
    echo Nav::widget([
        'options' => ['class' => 'navbar-nav me-auto'],
        'items' => $leftItems,
    ]);
}

echo Nav::widget([
    'options' => ['class' => $class],
    'items' => $items,
]);

?>

<?php if (!Yii::$app->user->isGuest) : ?>
    <div class="navbar-nav ms-auto">
        <?php
        echo Nav::widget([
            'options' => ['class' => 'navbar-nav'],
            'items' => $rightItems,
        ]);
        ?>
    </div>
<?php endif; ?>
