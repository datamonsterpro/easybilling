<?php

namespace app\assets\libs;

namespace app\assets\libs;

use yii\web\AssetBundle;

class  LazyFrameAsset extends AssetBundle
{
    /**
     * @var array
     */
    public $js = [
        'https://cdn.jsdelivr.net/npm/lazyframe@2.2.7/dist/lazyframe.min.js'
    ];

    public $css = [
        'https://cdn.jsdelivr.net/npm/lazyframe@2.2.7/dist/lazyframe.min.css'
    ];

}