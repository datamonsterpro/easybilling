<?php


namespace app\assets;

use yii\web\AssetBundle;
use yii\web\JqueryAsset;

class PaymentDiscountWidgetAsset extends AssetBundle
{

    public $js = [
        'js/paymentDiscountsWidget.js'
    ];

    public $depends = [
        JqueryAsset::class
    ];

}