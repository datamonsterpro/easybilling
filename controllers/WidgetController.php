<?php

namespace app\controllers;

use app\components\common\AppController;
use app\components\helpers\AppHelper;
use app\models\AccessToken;

class WidgetController extends AppController
{

    public function actionIndex()
    {
        $model = AccessToken::find()->where(['project_id' => $this->projectId])->one();
        $host = AppHelper::getStaticHost();
        return $this->render('index', ['token' => $model->token, 'host' => $host]);
    }

    public function actionTest()
    {
        $model = AccessToken::find()->where(['project_id' => $this->projectId])->one();
        return $this->render('test', ['token' => $model->token]);
    }

}