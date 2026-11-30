<?php

namespace app\assets\controllers;

use app\assets\AppAsset;
use yii\web\JqueryAsset;
use yii\web\View;

class DetailsControllerAsset extends AppAsset
{
    public $js = [
        'https://cdn.jsdelivr.net/npm/suggestions-jquery@19.2.0/dist/js/jquery.suggestions.min.js',
        'https://cdnjs.cloudflare.com/ajax/libs/inputmask/4.0.6/inputmask/inputmask.min.js',
        'https://cdnjs.cloudflare.com/ajax/libs/inputmask/4.0.6/inputmask/jquery.inputmask.min.js',
        'js/controllers/details.js'
    ];

    public $css = [
        'https://cdn.jsdelivr.net/npm/suggestions-jquery@19.2.0/dist/css/suggestions.min.css'
    ];

    public $jsOptions = [
        'position' => View::POS_END
    ];

    public $depends = [
        JqueryAsset::class
    ];
}