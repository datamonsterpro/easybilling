<?php

use app\components\common\AppModel;
use app\components\Translate;
use yii\helpers\Html;
use yii\web\View;

/* @var $this View */
/* @var $model AppModel */
?>

<?php foreach ($this->context->customs as $custom): ?>
    <?php if (isset($custom['disabled']) && $custom['disabled']): ?>
        <?php
        $custom['options']['disabled'] = true;
        ?>
        <?= Html::button(Translate::t($custom['text']), $custom['options']) ?>
    <?php else: ?>
        <?= Html::a(Translate::t($custom['text']), $custom['url'], $custom['options']) ?>
    <?php endif ?>
<?php endforeach; ?>

<?php if ($this->context->showView): ?>
    <?php if ($this->context->canView): ?>
        <?= Html::a(Translate::t('Просмотр'), ['view', 'id' => $model->id], ['class' => 'btn btn-info btn-sm']) ?>
    <?php endif; ?>
<?php endif; ?>

<?php if ($this->context->showEdit): ?>
    <?php if ($this->context->canEdit): ?>
        <?= Html::a(Translate::t('Изменить'), ['update', 'id' => $model->id, 'integration_id' => $integrationId], ['class' => 'btn btn-warning btn-sm', 'style' => 'margin-bottom: 2px']) ?>
    <?php else: ?>
        <?= Html::button(Translate::t('Изменить'), ['class' => 'btn btn-warning btn-sm', 'disabled' => true]) ?>
    <?php endif ?>
<?php endif ?>

<?php if ($this->context->showDelete): ?>
    <?php if ($this->context->canDelete): ?>
        <?php
        $deleteOptions = ['class' => 'btn btn-danger btn-sm', 'style' => 'margin-bottom: 2px'];
        if ($this->context->confirmDelete) {
            $deleteOptions['data'] = [
                    'confirm' => Translate::t($this->context->confirmDeleteText),
                    'method' => 'post',
            ];
        }
        ?>
        <?= Html::a(Translate::t('Удалить'), ['delete', 'id' => $model->id, 'integration_id' => $integrationId], $deleteOptions) ?>
    <?php else: ?>
        <?= Html::button(Translate::t('Удалить'), ['class' => 'btn btn-danger btn-sm btn-disabled', 'disabled' => true, 'style' => 'margin-bottom: 2px']) ?>
    <?php endif ?>
<?php endif ?>

<?php if ($this->context->canRestore): ?>
    <?= Html::a(Translate::t('Восстановить'), ['restore', 'id' => $model->id], ['class' => 'btn btn-default btn-sm', 'style' => 'margin-bottom: 2px']) ?>
<?php endif ?>

<?php if ($this->context->canCopy): ?>
    <?= Html::a(Translate::t('Копировать'), ['copy', 'id' => $model->id], ['class' => 'btn btn-secondary btn-sm', 'style' => 'margin-bottom: 2px']) ?>
<?php endif ?>

<?php if ($this->context->canRecommendation): ?>
    <?= Html::a(Translate::t('Помощь'), ['help', 'id' => $model->id], ['class' => 'btn btn-info btn-sm', 'style' => 'margin-bottom: 2px']) ?>
<?php endif ?>

<?php if ($this->context->actions): ?>
    <div class="btn-group" role="group" aria-label="Button group with nested dropdown">
        <div class="btn-group" role="group">
            <button type="button" class="btn btn-info dropdown-toggle btn-sm" data-toggle="dropdown"
                    aria-expanded="false">
                <?= Translate::t('Дополнительно') ?>
            </button>
            <div class="dropdown-menu">
                <?php foreach ($this->context->actions as $action): ?>
                    <a class="dropdown-item" href="<?= $action['url'] ?>"><?= $action['label'] ?></a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
<?php endif ?>