<?php

use app\components\common\AppDbTarget;

require(__DIR__ . '/globals.php');

$db = yii\helpers\ArrayHelper::merge(
    require(__DIR__ . '/db.php'),
    require(__DIR__ . '/db.local.php')
);

$params = yii\helpers\ArrayHelper::merge(
    require(__DIR__ . '/params.php'),
    require(__DIR__ . '/params.local.php')
);

$dbSender = require(__DIR__ . '/db.sender.php');

$config = [
    'id' => 'basic-console',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'timeZone' => 'Europe/Moscow',
    'controllerNamespace' => 'app\commands',
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm' => '@vendor/npm-asset',
        '@tests' => '@app/tests',
    ],
    'components' => [
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        'keyValueStorage' => [
            'class' => app\components\KeyValueStorage::class,
        ],
        'staticCache' => [
            'class' => yii\caching\ArrayCache::class,
        ],
        'schedule' => [
            'class' => \app\components\schedule\Schedule::class
        ],
        'log' => [
            'flushInterval' => 1,
            'targets' => [
                [
                    'class' => AppDbTarget::class,
                    'levels' => ['error'],
                    'except' => [
                        'yii\web\HttpException:404',
                        'yii\web\HttpException:429'
                    ]
                ],
            ],
        ],
        'db' => $db,
        'dbSender' => $dbSender,
    ],
    'params' => $params,
    /*
    'controllerMap' => [
        'fixture' => [ // Fixture generation command line.
            'class' => 'yii\faker\FixtureController',
        ],
    ],
    */
];

if (YII_ENV_DEV) {
    // configuration adjustments for 'dev' environment
    $config['bootstrap'][] = 'gii';
    $config['modules']['gii'] = [
        'class' => 'yii\gii\Module',
    ];
}

return $config;
