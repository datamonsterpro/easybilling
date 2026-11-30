<?php

use app\components\widgets\audit\RealPaymentsByProjectsWidget;

?>

<div class="row">
    <div class="col-6">
        <h4>Платежи по проектам</h4>
        <?= RealPaymentsByProjectsWidget::widget([]) ?>
    </div>

</div>


