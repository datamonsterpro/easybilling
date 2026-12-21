<?php

namespace app\models;

use yii\base\Model;

class ClosingDocUploadBatchForm extends Model
{

    public $batch;
    public $monthAt;

    public function rules()
    {
        return [
            // username and password are both required
            [['batch', 'monthAt'], 'required'],
        ];
    }

}