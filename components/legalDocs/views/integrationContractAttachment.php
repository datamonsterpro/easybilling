<?php

use app\models\Details;

/**
 * @var Details $customer
 * @var Details $contractor
 * @var int $number
 * @var string $date
 * @var bool $withSign
 * @var int $customerId
 */
?>
<style>
    body {
        font-size: 12px;
        line-height: 1.5em;
    }

    h2, h3 {
        text-align: center;
    }

    h3 {
        text-transform: uppercase;
    }

    .termin {
        text-decoration: underline;
        font-weight: bold;
        font-style: italic;
    }

    p {
        text-align: justify;
    }

    .outline {
        font-weight: bold;
        text-decoration: underline;
    }

    .italic-bold {
        font-weight: bold;
        font-style: italic;
    }
</style>

<p style="text-align: right">
    <strong>
        Приложение – Задание на оказание услуг
    </strong>
</p>
<p style="text-align: right">
    к договору оказания услуг #<?= $contractId ?> от <?= $contractDate ?>
</p>


<hr>

<p>
    <strong>
        ОБРАЗЕЦ
    </strong>
</p>
<p>
    Сделать реальный документ в Google Docs скопировав шапку и футер.
</p>
<p>
    Название документа: "apimonster_integration_attachment_<?= $contractId ?>"
</p>

<hr>

<p style="text-align: center">
    <strong>
        Задание на оказание услуг
    </strong>
</p>

<ol>
    <li>
        Настроить передачу регистрации на сайте Заказчика в сервис расположенный по веб-адресу <?= $site ?>.
    </li>
    <li>
        Настроить передачу платежа в сервис расположенный по веб-адресу <?= $site ?>.
    </li>
</ol>


<p>
    Подписи сторон:
</p>

<p>
    От имени Заказчика _________________ ____________________________
</p>

<p>
    От имени Исполнителя <img src="<?= $signatureImage ?>"> Лаптев А. А.
</p>