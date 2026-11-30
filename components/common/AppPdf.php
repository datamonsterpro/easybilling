<?php

namespace app\components\common;

use Mpdf\Mpdf;
use Yii;
use yii\base\Component;
use yii\base\ViewContextInterface;

abstract class AppPdf extends Component implements ViewContextInterface
{
    public $integration;

    /**
     * @var Mpdf
     */
    protected $pdf;

    protected $view;

    protected $title;

    public function init()
    {
        parent::init();
        $tmpDir = Yii::getAlias('@runtime') . '/pdf';
        $this->pdf = new Mpdf(['tempDir' => $tmpDir]);
        $this->view = Yii::$app->getView();
    }

    public function setTitle($title)
    {
        $this->title = $title;
    }

    public function getTitle()
    {
        return $this->title;
    }

    abstract function render();

    /**
     * Get views path
     * @return string
     */
    public function getViewPath()
    {
        return __DIR__ . '/views';
    }

}