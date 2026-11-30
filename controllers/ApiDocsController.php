<?php

namespace app\controllers;

use app\components\common\AppController;

class ApiDocsController extends AppController
{

    public function actionIndex()
    {
        $this->layout = 'raw';
        return $this->render('v1');
    }

}