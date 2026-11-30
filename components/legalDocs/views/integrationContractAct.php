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
<p style="text-align: center">
    <strong>
        Акт сдачи-приемки оказанных услуг
    </strong>
</p>


<table style="width: 100%">
    <tr>
        <td style="text-align: left">
            Москва
        </td>
        <td style="text-align: right">
            <?= $date ?>
        </td>
    </tr>
</table>


<?= $customer->company_name ?>, именуемое в дальнейшем "Заказчик" в лице <?= $customer->contact_in_face ?> на основании Устава, с одной стороны, и
<?= $contractor->company_name ?>, именуемое в дальнейшем "Исполнитель" в лице <?= $contractor->contact_in_face ?> на основании Устава, с другой стороны,
подписали настоящий акт сдачи-приемки оказанных услуг к договору оказания услуг #<?= $contractId ?> от <?= $contractDate ?> (далее – "Договор"), заключенному между Сторонами, о нижеследующем:

<p>
    1. В соответствии с условиями Договора Исполнитель оказал Заказчику следующие услуги:
    указаны в приложении к договору #<?= $contractId ?> "Приложение – Задание на оказание услуг".
</p>

<p>
    2. Стоимость услуг: <?= $amount ?> рублей.
</p>

<p>
    2.1. Не облагается НДС на основании 346.11 НК РФ (УСН).
</p>

<p>
    3. Обязательства Исполнителя по Договору исполнены надлежащим образом. Заказчик по объему и качеству выполненных
    Исполнителем услуг претензий не имеет.
</p>

<p>
    4. Заказчик должен подписать настоящий Акт в течение 5 календарных дней с момента получения.
</p>

<p>
    5. В случае, если Заказчиком не подписан Акт сдачи-приемки оказанных Услуг и не направлен мотивированный отказ в
    течение5 календарных дней, Услуги считаются оказанными надлежащим образом и принятыми Заказчиком.
</p>

<p>
    6. Настоящий Акт подписан в 2 (двух) экземплярах на русском языке, по одному для каждой из Сторон.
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
    Название документа: "osintmonster_integration_act_<?= $contractId ?>"
</p>

<hr>

<p>
    <strong>
        Процедура проверки выполенных услуг:
    </strong>
</p>

<ol>
    <li>
        После регистрации создается сделка в CRM
    </li>
</ol>

<p>
    От имени Исполнителя <img src="<?= $signatureImage ?>"> Лаптев А. А.
</p>
