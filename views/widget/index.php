<?php

use app\components\widgets\HighlightJsWidget;

?>

<h5>Баланс</h5>

<?php

$src = '<script type="text/javascript">
    var easyBillingBalanceClientConf = {
        "hash": "' . $token . '",
        "balance_selector":"easy_billing_balance",
        "customerEmail":""
    };
    (function (u, t, m) {
        var s = u.createElement(t), n = u.getElementsByTagName(t)[0];
        s.type = "text/javascript";
        s.async = true;
        s.src = m + "?v=" + Date.now();
        n.parentNode.insertBefore(s, n);
    })(document, "script", "' . $host . '/js/easybilling_balance.min.js");
</script>';

?>

<?= HighlightJsWidget::widget(['src' => $src, 'language' => 'javascript']); ?>

<h5>Форма оплаты</h5>

<?php

$src = '<script type="text/javascript">
    var easyBillingPaymentFormConf = {
        "hash": "' . $token . '",
        "containerSelector": "easy_billing_payment_container",
        "customerEmail": "",
        "purpose": "Оплата сервиса",
    };
    (function (u, t, m) {
        var s = u.createElement(t), n = u.getElementsByTagName(t)[0];
        s.type = "text/javascript";
        s.async = true;
        s.src = m + "?v=" + Date.now();
        n.parentNode.insertBefore(s, n);
    })(document, "script", "' . $host . '/js/easybilling_payment_form.min.js");
</script>';

?>

<?= HighlightJsWidget::widget(['src' => $src, 'language' => 'javascript']); ?>

<h5>Закрывающие документы</h5>

<?php

$src = '<script type="text/javascript">
    var easyBillingPaymentClosingDocConf = {
        "hash": "' . $token . '",
        "customerEmail": "",
    };
    (function (u, t, m) {
        var s = u.createElement(t), n = u.getElementsByTagName(t)[0];
        s.type = "text/javascript";
        s.async = true;
        s.src = m + "?v=" + Date.now();
        n.parentNode.insertBefore(s, n);
    })(document, "script", "' . $host . '/js/easybilling_closing_doc.min.js");
</script>';

?>

<?= HighlightJsWidget::widget(['src' => $src, 'language' => 'javascript']); ?>

<h5>Транзакции</h5>

<?php

$src = '<script type="text/javascript">
    var easyBillingTransactionConf = {
        "hash": "' . $token . '",
        "customerEmail": "",
    };
    (function (u, t, m) {
        var s = u.createElement(t), n = u.getElementsByTagName(t)[0];
        s.type = "text/javascript";
        s.async = true;
        s.src = m + "?v=" + Date.now();
        n.parentNode.insertBefore(s, n);
    })(document, "script", "' . $host . '/js/easybilling_transaction.min.js");
</script>';

?>

<?= HighlightJsWidget::widget(['src' => $src, 'language' => 'javascript']); ?>

<h5>Выбор тарифа</h5>

<?php

$src = '<script type="text/javascript">
    var easyBillingRateSelectorConf = {
        "hash": "' . $token . '",
        "productId": "",
        "customerEmail": "",
    };
    (function (u, t, m) {
        var s = u.createElement(t), n = u.getElementsByTagName(t)[0];
        s.type = "text/javascript";
        s.async = true;
        s.src = m + "?v=" + Date.now();
        n.parentNode.insertBefore(s, n);
    })(document, "script", "' . $host . '/js/easybilling_rate_selector.min.js");
</script>';

?>

<?= HighlightJsWidget::widget(['src' => $src, 'language' => 'javascript']); ?>

<h5>Обещанный платеж</h5>

<?php

$src = '<script type="text/javascript">
    var easyBillingPromisedPaymentConf = {
        "hash": "' . $token . '",
        "promisedPaymentId": "",
        "customerId": "",
    };
    (function (u, t, m) {
        var s = u.createElement(t), n = u.getElementsByTagName(t)[0];
        s.type = "text/javascript";
        s.async = true;
        s.src = m + "?v=" + Date.now();
        n.parentNode.insertBefore(s, n);
    })(document, "script", "' . $host . '/js/easybilling_promised_payment.min.js");
</script>';

?>

<?= HighlightJsWidget::widget(['src' => $src, 'language' => 'javascript']); ?>

<h5>Клики</h5>

<?php

$src = '<script type="text/javascript">
    var easyBillingClickClientConf = {
        "hash": "' . $token . '",
        "customerId": "",
    };
    (function (u, t, m) {
        var s = u.createElement(t), n = u.getElementsByTagName(t)[0];
        s.type = "text/javascript";
        s.async = true;
        s.src = m + "?v=" + Date.now();
        n.parentNode.insertBefore(s, n);
    })(document, "script", "' . $host . '/js/easybilling_click.min.js");
</script>
';

?>

<?= HighlightJsWidget::widget(['src' => $src, 'language' => 'javascript']); ?>
