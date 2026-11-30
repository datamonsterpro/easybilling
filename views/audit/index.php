<?php

use app\components\widgets\audit\PromisedPaymentAuditWidget;
use app\components\widgets\audit\CustomersWithoutSubscriptionWidget;
use app\components\widgets\audit\CustomersWithoutTransactionsC4Widget;
use app\components\widgets\audit\CustomersWithBiggestBalanceWidget;
use app\components\widgets\audit\CustomersDoubleC4TransactionsWidget;
use app\components\widgets\audit\DoubleTransactionsByExIdWidget;
use app\components\widgets\audit\NewCustomersWithBadTransactionsWidget;

?>

<div class="row">
    <div class="col-6">
        <?= PromisedPaymentAuditWidget::widget() ?>
    </div>
    <div class="col-6">
        <?= NewCustomersWithBadTransactionsWidget::widget() ?>
    </div>
    <div class="col-6">
        <?= CustomersWithoutSubscriptionWidget::widget() ?>
    </div>
    <div class="col-6">
        <?= CustomersWithoutTransactionsC4Widget::widget() ?>
    </div>
    <div class="col-6">
        <?= CustomersDoubleC4TransactionsWidget::widget() ?>
    </div>
    <div class="col-6">
        <?= DoubleTransactionsByExIdWidget::widget() ?>
    </div>
    <div class="col-6">
        <?= CustomersWithBiggestBalanceWidget::widget() ?>
    </div>
</div>