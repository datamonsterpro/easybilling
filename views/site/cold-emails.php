<?php

use app\components\helpers\ImageHelper;

?>

<div class="px-4 py-5 my-5 text-center">
    <h1 class="display-5 fw-bold"><?= $title ?></h1>
    <div class="col-lg-6 mx-auto">
        <p class="lead mb-4"><?= $description ?></p>
        <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
            <a href="/brief/" class="btn btn-primary btn-lg px-4 gap-3">Обсудить</a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <h4 class="mt-5">
            План работы
        </h4>
        <ol>
            <li>
                Соберем с сайтов базу email ваших потенциальных клиентов по ключевым словам и технологиям, обычно до
                3000 email/сегмент.
            </li>
            <li>
                Отфильтруем нерабочие email
            </li>
            <li>
                Поможем составить текст письма с оценкой email-чекеров 9/10 и выше
            </li>
            <li>
                Настроим автоматическую рассылку с учетом рекомендаций непопадания в спам
            </li>
        </ol>
    </div>
    <div class="col-md-6">
        <h4 class="mt-5">
            Результат
        </h4>
        <ol>
            <li>
                250 писем с одного email-аккаунта в неделю
            </li>
            <li>
                Конверсия в ответ 2-10%
            </li>
        </ol>
    </div>
    <div class="col-md-6">
        <h4 class="mt-5">
            Наши преимущества
        </h4>
        <ol>
            <li>
                <p>
                    Четкий предсказуемый процесс рассылки
                </p>
                <p>
                    Нам там также как и вам было трудно запустить рассылки, так как не было понимания как его делать. Но
                    мы разобрались и сделали пошаговый процесс, позволяющий запускать до 10 рассылок в день.
                </p>
            </li>
            <li>
                <p>
                    Собственный сервис сбора email на сайтах osintmonster.
                </p>
                <p>
                    Мы можем найти все сайты ваших потенциальных клиентов и собрать оттуда email. При заказе услуги
                    рассылки - сервис бесплатен.
                </p>
            </li>
        </ol>
    </div>
    <div class="col-md-6">
        <h4 class="mt-5">
            Стоимость
        </h4>
        <ol>
            <li>
                Сбор базы и запуск рассылки на 1 сегмент - от 10000 руб + стоимость сервиса email-рассылки.
            </li>
            <li>
                Можете работать самостоятельно, у нас есть <a
                        href="https://lmsly.io/course/d055cfb4-e748-4315-b73b-2b9f4fa08ba5/">курс</a>.
            </li>
        </ol>
    </div>
</div>

<h3 class="mt-5">Кейсы</h3>

<p>
    На чудеса массовой лидогенерации рассчитывать не стоит, но если попасть в потребность и не попасть в спам, то канал
    принесет
    новые лиды.
</p>

<p>
    Если у вас большой чек или контакт может принести много клиентов - попробовать стоит.
</p>


<?php


$cases = [
    [
        'img' => ImageHelper::getResizeToWidth(Yii::getAlias('@app') . '/web/images/cases/case1.png', 500)
    ],
    [
        'img' => ImageHelper::getResizeToWidth(Yii::getAlias('@app') . '/web/images/cases/case2.png', 500)
    ]
];


?>

<div class="row">
    <?php foreach ($cases as $case): ?>
        <div class="col-md-6">
            <img class="img-thumbnail" src="<?= $case['img'] ?>">
        </div>
    <?php endforeach; ?>
</div>

<hr>

<div class="text-center">
    <a href="/brief/" class="btn btn-primary btn-lg px-4 gap-3">Обсудить</a>
</div>