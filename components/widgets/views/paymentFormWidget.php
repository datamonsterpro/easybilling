<?php

use app\components\helpers\UtmHelper;
use app\components\Translate;
use app\components\widgets\AlertWidget;
use app\components\widgets\PaymentDiscountsWidget;
use yii\bootstrap5\ActiveForm;
use yii\web\View;


/* @var $this View */
/* @var $items array */
/* @var $checkoutForm string */
?>

<?php if (!$isValidRate): ?>
    <?= AlertWidget::widget(['message' => $invalidRateMessage, 'type' => 'danger']) ?>
<?php endif ?>

<p>
    <?= Translate::t('Хотите сэкономить? Можно оплачивать кешбэком с расходов на рекламу через сервис %1%.', [
        '1' => '<a href="' . UtmHelper::addSelfUtm('https://adbonus.datamonster.ru/') . '">adbonus</a>'
    ]) ?>
</p>

<div class="card card-primary card-outline card-outline-tabs">
    <div class="card-header p-0 border-bottom-0">
        <ul class="nav nav-tabs" id="myTab" role="tablist">
            <?php foreach ($items as $item): ?>
                <?php
                if (!$item['isVisible']) {
                    continue;
                }
                ?>
                <?php
                if ($item['isActive']) {
                    $class = 'nav-link active';
                } else {
                    $class = 'nav-link';
                }
                ?>
                <li class="nav-item" role="presentation">
                    <a class="<?= $class ?>" id="<?= $item['id'] ?>-tab" data-bs-toggle="tab"
                       href="#<?= $item['id'] ?>"
                       role="tab"
                       aria-controls="home" aria-selected="true"><?= Translate::t($item['title']) ?></a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
    <div class="card-body" style="padding-top: 20px">
        <div class="tab-content" id="myTabContent">
            <?php foreach ($items as $item): ?>
                <?php
                if (!$item['isVisible']) {
                    continue;
                }
                ?>
                <?php
                if ($item['isActive']) {
                    $class = 'tab-pane fade show active';
                } else {
                    $class = 'tab-pane fade';
                }
                ?>
                <div class="<?= $class ?>" id="<?= $item['id'] ?>" role="tabpanel" aria-labelledby="home-tab">
                    <div class="row">
                        <div class="col-6">
                            <?php $form = ActiveForm::begin(['action' => $item['action']]) ?>
                            <?= $form->field($checkoutForm, 'amount')->textInput(['value' => 4900]) ?>
                            <?php if ($item['canSavePaymentMethod']): ?>
                                <?= $form->field($checkoutForm, 'savePaymentMethod')->checkbox() ?>
                            <?php endif; ?>
                            <div>
                                <button type="submit"
                                        class="btn btn-success"
                                        <?php if (!$isValidRate): ?>disabled<?php endif ?>> <?= Translate::t('Оплатить') ?></button>
                            </div>
                            <small class="text-muted">
                                <?= Translate::t($item['comment']) ?>
                            </small>
                            <?php ActiveForm::end() ?>
                        </div>
                        <div class="col-6">
                            <?= PaymentDiscountsWidget::widget() ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<p>
    <small class="text-muted"> <?= Translate::t('Если вы резидент РФ, используйте YooMoney или счет для юрлица.') ?></small>
    <br>
    <small class="text-muted"> <?= Translate::t('Если вы за пределами РФ, используйте Payeer.') ?></small>
</p>

