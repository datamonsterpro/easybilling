<?php

namespace app\modules\api\components;

use yii\filters\Cors;

class ApiPublicController extends ApiController
{

    public function behaviors()
    {
        $behaviors = parent::behaviors();
        unset($behaviors['authenticator']);
        return $behaviors;
    }

}