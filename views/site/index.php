<?php

use app\components\widgets\QuickStartWidget;


/* @var $this yii\web\View */

$this->title = Yii::$app->name;
?>
<div class="site-index">

    <h4>Инструкция</h4>

    <?= QuickStartWidget::widget() ?>


</div>
