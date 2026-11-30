<?php
/**
 * Created by PhpStorm.
 * User: aleksey
 * Date: 20.07.17
 * Time: 1:29
 */

namespace app\components\widgets;

use app\components\common\AppWidget;
use yii\helpers\Url;

class SearchButtonsWidget extends AppWidget
{
    public $resetUrl;

    public $exportToCSV;

    public $exportToCSVRoute;

    public $extendedFilter = false;

    public $showHr = true;

    public $clearUrl;

    public function run()
    {
        if (!$this->resetUrl) {
            $this->resetUrl = Url::to(['index']);
        } else {
            $this->resetUrl = Url::to($this->resetUrl);
        }

//        if ($this->exportToCSV || $this->extendedFilter) {
//            SearchButtonWidgetAsset::register($this->getView());
//        }

        return $this->render('searchButtonsWidget',
            [
                'resetUrl' => $this->resetUrl,
                'exportToCSV' => $this->exportToCSV,
                'exportToCSVRoute' => $this->exportToCSVRoute,
                'extendedFilter' => $this->extendedFilter,
                'showHr' => $this->showHr,
                'clearUrl' => $this->clearUrl
            ]);
    }
}