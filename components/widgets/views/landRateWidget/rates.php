<?php

use app\components\helpers\CurrencyHelper;
use app\models\Rate;
use yii\web\View;
use app\components\widgets\SaleSchemeWidget;

/** @var $this View */
/** @var $models Rate[] */

?>


<div class="row row-cols-1 row-cols-md-3 mb-3 text-center" style="padding-top: 20px">
    <?php foreach ($models as $item): ?>
        <div class="col-sm">
            <div class="card mb-4 shadow-sm">
                <div class="card-header">
                    <h4 class="my-0 font-weight-normal"><?= $item->title ?></h4>
                </div>
                <div class="card-body">
                    <div class="rate-price" data-price="<?= $item->price ?>">
                        <span class="old-price text-danger" style="font-size: 11px"><s></s></span>
                        <h4 class="card-title pricing-card-title">
                            <?php if ($item->is_custom): ?>
                                По запросу
                            <?php else: ?>
                                <?php if ($item->price > 0): ?>
                                    <span>
                                    <?= CurrencyHelper::format($item->price) ?>
                                    </span>
                                    <small class="text-muted">/мес.</small>
                                <?php else: ?>
                                    Бесплатно
                                <?php endif; ?>
                            <?php endif; ?>
                        </h4>
                    </div>
                    <ul class="list-unstyled">
                        <li>
                            <p>
                                Сайты и контакты по ключевым словам и технологиям
                            </p>
                        </li>
                        <li>
                            <p>
                                Телеграм каналы для поиска рекламных площадок
                            </p>
                        </li>
                        <li>
                            <p>
                                До <?= $item->records_limit ?> записей в одной выгрузке.
                            </p>
                        </li>
                        <li>
                            <p>
                                Количество выгрузок - любое.
                            </p>
                        </li>
                        <?php if ($item->price > 0): ?>
                            <li>
                                <p>
                                    Доступ к базовой схеме холодных продаж в miro.
                                </p>
                            </li>
                        <?php endif; ?>
                        <?php if ($item->has_api): ?>
                            <li>
                                <p>
                                    Доступ к API
                                </p>
                            </li>
                        <?php endif; ?>
                        <?php if ($item->comment): ?>
                            <li>
                                <hr>
                                <?= $item->comment ?>
                                <hr>
                            </li>
                        <?php endif; ?>
                    </ul>
                    <a href="/register/"
                       class="btn btn-lg btn-block btn-primary">Попробовать</a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?= SaleSchemeWidget::widget() ?>

<div>
    <h4 class="mt-5">FAQ</h4>
    <p>
        <small class="text-muted">
            <strong>Почему OsintMonster выгодно?</strong>
            <br>
            В отличие от других сервисов, вы платите не за количество записей, а оплачиваете доступ за фиксированную
            цену, имея возможность комфортно изучать данные не оплачивая лишнюю информацию.
        </small>
    </p>
    <p>
        <small class="text-muted">
            <strong>Что такое запись?</strong>
            <br>
            Это одна строчка с сайтом и контактами в выгрузке.
        </small>
    </p>
    <p>
        <small class="text-muted">
            <strong>Что такое выгрузка?</strong>
            <br>
            Это csv-файл в котором собраны данные по вашим условиям, например все сайты клиник.
        </small>
    </p>

</div>

