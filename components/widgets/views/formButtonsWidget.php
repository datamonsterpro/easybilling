<?php

use app\components\Translate;
use yii\web\View;
use yii\bootstrap5\Html;

/* @var $this View */
/* @var $isNewRecord int */
/* @var $createText string */
/* @var $updateText string */
/* @var $customButtons array */
/* @var $id string */


?>

<hr>

<div class="form-group">
    <?= Html::submitButton(Translate::t($isNewRecord ? $createText : $updateText), [
            'class' => $isNewRecord ? 'btn btn-success' : 'btn btn-primary',
            'id' => $id
    ]) ?>
    <?php if ($customButtons): ?>
        &nbsp;|&nbsp;
    <?php endif; ?>

    <?php foreach ($customButtons as $customButton): ?>
        <?php if (!isset($customButton['enabled']) || $customButton['enabled']): ?>
            <?= Html::a(Translate::t($customButton['content']), $customButton['url'], $customButton['options']) ?>
        <?php else: ?>
            <?php
            $customButton['options']['disabled'] = true;
            ?>
            <?= Html::button(Translate::t($customButton['content']), $customButton['options']) ?>
        <?php endif; ?>
    <?php endforeach ?>

</div>