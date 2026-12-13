<?php

namespace app\commands;


use app\components\Cache;
use app\components\helpers\FileHelper;
use app\components\Logger;
use app\components\service\telegram\api\TelegramApiClient;
use app\models\User;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Exception\ServerException;
use Yii;
use yii\console\Controller;

/**
 * Class DeployController
 * @package app\commands
 */
class DeployController extends Controller
{

    public function actionCheck()
    {
        $dirs = [
            \Yii::getAlias('@runtime/image-helper'),
        ];

        foreach ($dirs as $dir) {
            if (!file_exists($dir)) {
                FileHelper::createDirectory($dir);
            }
            if (file_exists($dir)) {
                Logger::success($dir);
            } else {
                Logger::error($dir);
            }
        }

        Logger::trace('Date: ' . date('Y-m-d H:i:s'));
    }

    public function actionPreProcessing()
    {
        Logger::trace(('PRE PROCESSING'));

        Logger::trace(('DONE'));
    }

    public function actionPostProcessing()
    {
        Logger::trace('POST PROCESSING');

        $this->actionCheckDb();

        $dirs = [
            '@runtime/cache',
            '@app/web/assets',
        ];

        foreach ($dirs as $dir) {
            $path = Yii::getAlias($dir);
            FileHelper::createDirectory($path);
            if (is_writable($path)) {
                Logger::success($path);
            } else {
                Logger::error($path);
            }
        }

        Cache::set('test', 100, 60);

        Logger::trace('DONE');
    }

    public function actionCheckDb()
    {
        Logger::trace(Yii::$app->db->dsn);

        Yii::$app->db->createCommand('SHOW DATABASES')->execute();

        try {
            $pdo = new \PDO(Yii::$app->db->dsn, 'easybilling_user', 'eDasdsa123!');
            var_dump($pdo->query('SHOW DATABASES')->fetchAll());
        } catch (PDOException $e) {
            echo $e->getMessage();
        }

    }

}