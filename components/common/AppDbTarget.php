<?php

namespace app\components\common;

use app\components\helpers\TextHelper;
use app\components\Logger;
use app\components\service\telegram\api\TelegramApiClient;
use Exception;
use Throwable;
use yii\helpers\VarDumper;
use yii\log\DbTarget;
use yii\log\LogRuntimeException;

class AppDbTarget extends DbTarget
{

    public function export()
    {
        if ($this->db->getTransaction()) {
            // create new database connection, if there is an open transaction
            // to ensure insert statement is not affected by a rollback
            $this->db = clone $this->db;
        }

        $tableName = $this->db->quoteTableName($this->logTable);
        $sql = "INSERT INTO $tableName ([[level]], [[category]], [[log_time]], [[prefix]], [[message]])
                VALUES (:level, :category, :log_time, :prefix, :message)";
        $command = $this->db->createCommand($sql);
        foreach ($this->messages as $message) {
            [$text, $level, $category, $timestamp] = $message;
            if (!is_string($text)) {
                // exceptions may not be serializable if in the call stack somewhere is a Closure
                if ($text instanceof Throwable || $text instanceof Exception) {
                    $text = (string)$text;
                } else {
                    $text = VarDumper::export($text);
                }
            }

            $excludeCategory = [
                'yii\web\HttpException:404',
                'yii\web\HttpException:429'
            ];

            $excludeMessages = [
                'Forbidden: bot was blocked by the user',
            ];

            $bypassAdminMessageCategories = [
                'application',
            ];

            foreach ($excludeMessages as $excludeMessage) {
                if (TextHelper::hasText($text, $excludeMessage)) {
                    continue 2;
                }
            }

//            if (!in_array($category, $bypassAdminMessageCategories)) {
//                TelegramApiClient::sendAdminMessage($text);
//            }

            if (TextHelper::hasText($text, 'PDOException')) {
                Logger::logToFile($text);
            }



            if ($command->bindValues([
                    ':level' => $level,
                    ':category' => $category,
                    ':log_time' => $timestamp,
                    ':prefix' => $this->getMessagePrefix($message),
                    ':message' => $text,
                ])->execute() > 0) {
                continue;
            }


            throw new LogRuntimeException('Unable to export log through database!');
        }

    }

}