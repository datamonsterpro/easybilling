<?php
/**
 * Created by PhpStorm.
 * User: aleksey
 * Date: 20.10.17
 * Time: 1:25
 */

namespace app\assets\libs;


use yii\web\AssetBundle;
use yii\web\View;

class AmChartsAsset extends AssetBundle
{

    public $js = [
        'https://www.amcharts.com/lib/3/amcharts.js',
        'https://www.amcharts.com/lib/3/serial.js',
    ];

    public $jsOptions = [
        'position' => View::POS_HEAD
    ];

}