<?php

use app\modules\domain\components\widgets\SiteSearchWidget;
use app\modules\domain\components\widgets\SiteStatWidget;
use app\components\widgets\YouTubeWidget;

?>

<h3>Сайты и контакты</h3>

<div class="row">
    <div class="col-md-12">
        <?= SiteSearchWidget::widget() ?>
    </div>
</div>

<h4 class="mt-5">Статистика по сайтам</h4>
<?= SiteStatWidget::widget() ?>

<h4 class="mt-5">Инструкция</h2>

<?= YouTubeWidget::widget(['url' => 'https://youtu.be/pL4VM3ByVmo']) ?>
