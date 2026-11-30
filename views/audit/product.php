<?php

use app\components\widgets\audit\RealPaymentsByMonthWidget;
use app\models\Transaction;

?>

<div class="row">
    <div class="col-6">
        <h4>Все платежи</h4>
        <?= RealPaymentsByMonthWidget::widget([]) ?>
    </div>
    <div class="col-6">
        <h4>Реальные платежи</h4>
        <?= RealPaymentsByMonthWidget::widget(['paymentTypeId' => [Transaction::PAYMENT_TYPE_ID_CARD, Transaction::PAYMENT_TYPE_ID_INVOICE, Transaction::PAYMENT_TYPE_ID_CARD]]) ?>
    </div>

</div>


