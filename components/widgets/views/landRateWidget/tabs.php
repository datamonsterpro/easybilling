<?php

use app\components\Translate;
use app\models\Rate;
use yii\bootstrap5\Tabs;
use yii\web\View;

/* @var $this View */
/* @var $currency string */
/* @var $period string */
/* @var $locale string */
/* @var $plans array */
/* @var $rates1 Rate[] */
/* @var $rates2 Rate[] */
/* @var $rates3 Rate[] */

?>
<a id="rates"></a>

<script type="application/javascript">
    ratesCurrency = '<?= $currency ?>';
    ratesPeriod = '<?= $period ?>';
    ratesLocale = '<?= $locale ?>';
</script>


<div class="pricing-header px-3 py-3 pt-md-5 pb-md-4 mx-auto text-center">
    <h1 class="display-4"><?= Translate::t('Тарифы') ?></h1>
    <p>
        <?= Translate::t('Делайте любое количество выгрузок за фиксированную цену') ?>.
    </p>
</div>

<hr>

<div class="row">
    <div class="col-2">

    </div>
    <div class="col-8">
        <h5 class="text-center">
            <?= Translate::t('Тарифные планы') ?>
        </h5>
        <div class="row">
            <?php foreach ($plans as $plan): ?>
                <div class="col-md-3">
                    <input class="form-check-input rate-plan-item" type="radio" name="plan" id="<?= $plan['id'] ?>"
                        <?php if ($plan['is_active']): ?>
                            checked
                        <?php endif; ?>
                           value="<?= $plan['discount'] ?>">
                    <label class="form-check-label" for="<?= $plan['id'] ?>">
                        <?= $plan['name'] ?>
                    </label>
                    <br>
                    <small class="text-muted">
                        <?php if ($plan['discount']): ?>
                            <?= Translate::t('Скидка') ?> <?= $plan['discount'] ?>%
                        <?php else: ?>
                            <?= Translate::t('Нет скидки') ?>
                        <?php endif; ?>
                    </small>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="col-2">

    </div>
</div>

<hr>

<p>
    Если чего-то не хватает или у вас явно нестандартная задача - <a href="/brief/">напишите</a> нам, предложим решение.
</p>

<?php

echo Tabs::widget([
    'items' => [
        [
            'label' => 'Базовые',
            'content' => $this->render('rates', [
                'models' => $rates1,
            ]),
            'active' => true,
        ],
        [
            'label' => 'Расширенные',
            'content' => $this->render('rates', [
                'models' => $rates2,
            ]),
        ],
//        [
//            'label' => 'Enterprise',
//            'content' => $this->render('rates', [
//                'models' => $rates3,
//            ]),
//        ],
    ],
]);

?>



