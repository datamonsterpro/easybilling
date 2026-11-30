<?php

use app\components\Translate;
use yii\helpers\Html;
use yii\web\View;

/**
 * @var $this View
 * @var $clearUrl string
 * @var $resetUrl string
 * @var $exportToCSV string
 * @var $exportToCSVRoute string
 * @var $extendedFilter string
 * @var $showHr string
 */

?>
<div class="form-group">
    <?= Html::submitButton(Translate::t('Поиск'), ['class' => 'btn btn-primary']) ?>
    <?= Html::a(Translate::t('Сбросить'), $resetUrl, ['class' => 'btn btn-default']) ?>
    <?php if($clearUrl): ?>
    <?= Html::a(Translate::t('Очистить'), $clearUrl, ['class' => 'btn btn-danger']) ?>
    <?php endif; ?>
    <?php if ($exportToCSV) { ?>
        <?= Html::submitButton(Translate::t('Экспорт в CSV'), ['class' => 'btn btn-primary btn-export-csv', 'data-url' => $exportToCSVRoute]) ?>
    <?php } ?>
    <?php if ($extendedFilter) : ?>
        |
        <small>
            <?= Html::a(Translate::t('Расширенный фильтр'), 'javascript:void(0)', ['id' => 'show_extended_filter']); ?>
        </small>
    <?php endif; ?>
</div>

<?php if ($showHr): ?>
    <hr>
<?php endif; ?>