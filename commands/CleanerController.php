<?php


namespace app\commands;


use app\components\common\AppConsoleController;
use app\components\helpers\DateHelper;
use app\components\Logger;
use app\models\ApiRequestLog;
use app\models\BalanceChangeLog;
use app\models\Click;
use app\models\CommandExecuteLog;
use app\models\EmailEventLog;
use app\models\EventQueue;
use app\models\Log;


use Yii;

class CleanerController extends AppConsoleController
{

    public function actionRun()
    {
        Logger::trace('start');

        $tables = [
            Log::tableName() => 7,
            ApiRequestLog::tableName() => 7,
            CommandExecuteLog::tableName() => 1,
            EventQueue::tableName() => 30,
            EmailEventLog::tableName() => 30,
            Click::tableName() => 90,
            BalanceChangeLog::tableName() => 30,
        ];

        foreach ($tables as $table => $days) {
            $ts = time() - 86400 * $days;
            $field = 'created_at';

            switch ($table) {
                case Log::tableName():
                    $field = 'log_time';
                    break;
            }


            Logger::trace(' - ' . $table . '.' . $field . ' < ' . DateHelper::formatAsTrace($ts));

            Yii::$app->db->createCommand('DELETE FROM ' . $table . ' WHERE ' . $field . ' <= :ts', ['ts' => $ts])->execute();
        }

        Logger::trace('done');
    }
}