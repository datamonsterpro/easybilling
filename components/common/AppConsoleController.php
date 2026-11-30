<?php

namespace app\components\common;

use app\components\ArrayHelper;
use app\models\CommandExecuteLog;
use yii\console\Controller;

class AppConsoleController extends Controller
{

    public function beforeAction($action)
    {
        $command = ArrayHelper::getValue($_SERVER['argv'], 1);

        unset($_SERVER['argv'][0]);
        unset($_SERVER['argv'][1]);

        $params = implode(' ', $_SERVER['argv']);

        $log = new CommandExecuteLog();
        $log->command = $command;
        $log->params = $params;
        $log->save();

        return parent::beforeAction($action);
    }

}