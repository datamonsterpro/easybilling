<?php

namespace app\controllers;

use app\components\common\AppController;

class AuditController extends AppController
{

    public function actionIndex()
    {
        return $this->render('index');
    }

    public function actionProduct()
    {
        return $this->render('product');
    }

    public function actionGlobal()
    {
        return $this->render('global');
    }

}