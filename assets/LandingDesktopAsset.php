<?php
/**
 * Created by PhpStorm.
 * User: aleksey
 * Date: 20.10.17
 * Time: 1:25
 */

namespace app\assets;


use yii\web\AssetBundle;
use yii\web\View;

class LandingDesktopAsset extends AssetBundle
{

    public $js = [
    ];

    public $css = [
        'https://getbootstrap.com/docs/4.6/examples/album/album.css'
    ];

    public $jsOptions = [
        'position' => View::POS_HEAD
    ];

}