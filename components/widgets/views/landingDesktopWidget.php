<?php

use yii\web\View;
use app\components\widgets\SaleSchemeWidget;
use app\components\widgets\RutubeWidget;
use app\components\helpers\DeviceDetectorHelper;
use app\components\helpers\ImageHelper;

/** @var $this View */
/** @var $title string */
/** @var $description string */

$img = Yii::getAlias('@app') . '/web/images/demo.png'

?>


<div class="px-4 py-5 my-5 text-center">
    <h1 class="display-5 fw-bold">Поиск клиентов и конкурентов <br>по всем сайтам в интернете</h1>
    <div class="col-lg-6 mx-auto">
        <p class="lead mb-4"><?= $description ?></p>
        <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
            <a href="/register/" class="btn btn-primary btn-lg px-4 gap-3">Регистрация</a>
        </div>
    </div>
</div>

<div class="text-center" style="padding: 20px;">
    <?php if (DeviceDetectorHelper::isMobile()): ?>
        <?= RutubeWidget::widget(['id' => '6a4ccff0b1876a5e41b10af15a61ddba', 'width' => 720 * 0.4, 'height' => 405 * 0.4]) ?>
    <?php else: ?>
        <?= RutubeWidget::widget(['id' => '6a4ccff0b1876a5e41b10af15a61ddba', 'width' => 720, 'height' => 405]) ?>
    <?php endif; ?>
</div>

<h2 class="mt-5">Возможности</h2>

<?php

$items = [
    [
        'title' => 'Открытая информация по всем сайтам в одном месте',
        'content' => '<p>Мы собрали открытые данные по 12 000 000 сайтов - title, description, контакты, инн, технологии и сделали возможность формировать выгрузки по нужным вам условиям.</p>'
    ],
    [
        'title' => 'Поиск выручки по ИНН',
        'content' => 'Если на сайте есть ИНН и по ИНН удалось найти выручку - мы ее покажем.'
    ],
    [
        'title' => 'Создавайте свои персональные выгрузки для холодных продаж',
        'content' => '
<p>Можно искать сайты по ключевым словам в title, description, технологиям, инн, телефонам.</p>
<p>Например можно найти все клиники, застройщиков, автодилеров с нужными сервисами на сайте и предложить свои услуги.</p>
<p><a href="/docs/osintmonster_query_demo.xlsx">Пример выгрузки</a>, <a href="https://vc.ru/marketing/1601196">кейс</a></p>'
    ],
    [
        'title' => 'Доступ к данным по API',
        'content' => '<p>Для автоматизации процессов, необходимые выгрузки можно забирать по API в формате CSV.</p>'
    ],
    [
        'title' => 'Персональный парсинг',
        'content' => '<p>У нас большой опыт разработки, возможно мы сможем спарсить данные с нужного вам сайта в формате CSV или выгрузить по API.</p><p>Оставьте заявку <a href="/brief">здесь</a>.</p>'
    ],
];

?>

<div class="row">
    <?php foreach ($items as $item): ?>
        <div class="col-md-6">
            <h5 class="mt-5"><?= $item['title'] ?></h5>
            <p>
                <?= $item['content'] ?>
            </p>
        </div>
    <?php endforeach; ?>
</div>

<h2 class="mt-5">Пример выгрузки</h2>

<p>
    Выгрузка медклиник по ключевому слову "медклиника".
</p>

<div>
    <img class="img-thumbnail img-fluid"
         src="<?= ImageHelper::getResizeToWidth(ImageHelper::getLocalFileName('/images/demo.png'), 1100) ?>">
</div>


<?= SaleSchemeWidget::widget() ?>

