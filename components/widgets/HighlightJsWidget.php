<?php
/**
 * Created by PhpStorm.
 * User: aleksey
 * Date: 06.11.17
 * Time: 15:40
 */

namespace app\components\widgets;

use app\assets\HighlightJsWidgetAsset;
use app\components\common\AppWidget;
use app\components\helpers\JsonHelper;

class HighlightJsWidget extends AppWidget
{
    const LANGUAGE_HTML = 'html';
    const LANGUAGE_PHP = 'php';
    const LANGUAGE_JS = 'javascript';
    const LANGUAGE_SQL = 'sql';
    const LANGUAGE_JSON = 'json';

    public $src;

    public $language;

    public function init()
    {
        HighlightJsWidgetAsset::register($this->view);
    }

    public function run()
    {
        $this->src = $this->src ? trim($this->src) : null;
        if ($this->language === self::LANGUAGE_JSON) {
            $this->src = JsonHelper::decode($this->src);
            $this->src = JsonHelper::encode($this->src, [JSON_PRETTY_PRINT]);
            $this->src = $this->src ? urldecode($this->src) : null;
            $this->src = $this->src ? urldecode($this->src) : null;
        }
        $content = $this->render('highlightJsWidget', [
            'language' => $this->language,
            'src' => $this->src
        ]);

        $content = trim($content);

        return $content;
    }
}