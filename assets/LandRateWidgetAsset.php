<?php


namespace app\assets;

use yii\web\AssetBundle;
use yii\web\JqueryAsset;

class LandRateWidgetAsset extends AssetBundle
{

    public $js = [
        'js/landRateWidget.js'
    ];

    public $depends = [
        JqueryAsset::class
    ];

}