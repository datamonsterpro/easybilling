<?php

/* @var $this View */

/* @var $content string */

use app\assets\AppAsset;
use app\components\helpers\ImageHelper;
use app\components\widgets\CountersWidget;
use app\components\widgets\FlashWidget;
use app\components\widgets\FooterWidget;
use app\components\widgets\JsVarsWidget;
use app\components\widgets\SeoWidget;
use app\components\widgets\TopMenuWidget;
use yii\bootstrap5\NavBar;
use yii\helpers\Html;
use yii\web\View;
use yii\widgets\Breadcrumbs;
use app\components\widgets\LeftMenuWidget;

AppAsset::register($this);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <?= SeoWidget::widget(['externalView' => $this]) ?>
    <?php $this->registerCsrfMetaTags() ?>
    <?php $this->head() ?>
    <?= CountersWidget::widget() ?>
</head>
<body>
<?php $this->beginBody() ?>

<div class="container-fluid">
    <div class="row">
        <?= LeftMenuWidget::widget() ?>
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4" style="padding-top: 30px">
                <?= Breadcrumbs::widget([
                        'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
                ]) ?>

                <?= JsVarsWidget::widget() ?>
                <?= FlashWidget::widget() ?>

                <?= $content ?>
        </main>
    </div>
</div>

<?= FooterWidget::widget() ?>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
