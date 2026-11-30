<?php

namespace app\assets\libs;

use app\assets\AppAsset;
use yii\web\JqueryAsset;

class Table2CsvAsset extends AppAsset
{

    public $js = [
        'js/lib/table2csv.js'
    ];

    public $depends = [
        JqueryAsset::class
    ];

}