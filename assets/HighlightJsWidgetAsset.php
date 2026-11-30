<?php
/**
 * Created by PhpStorm.
 * User: aleksey
 * Date: 06.11.17
 * Time: 15:42
 */

namespace app\assets;


use yii\web\View;

class HighlightJsWidgetAsset extends AppAsset
{
    public $js = [
        '/libs/highlight/highlight.min.js',
    ];

    public $css = [
        '/libs/highlight/default.min.css',
    ];

    public $jsOptions = [
        'position' => View::POS_END
    ];

    /**
     * @param View $view
     * @return static
     */
    public static function register($view)
    {
        $view->registerJs('hljs.highlightAll();');
        return parent::register($view);
    }
}