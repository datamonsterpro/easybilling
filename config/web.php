<?php

use app\components\Formatter;
use app\components\common\AppDbTarget;
use yii\web\JsonParser;

require(__DIR__ . '/globals.php');

$db = yii\helpers\ArrayHelper::merge(
    require(__DIR__ . '/db.php'),
    require(__DIR__ . '/db.local.php')
);


$params = yii\helpers\ArrayHelper::merge(
    require(__DIR__ . '/params.php'),
    require(__DIR__ . '/params.local.php')
);

$rules = require(__DIR__ . '/rules.php');

$config = [
    'id' => 'siteparser',
    'language' => 'ru_RU',
    'timeZone' => 'Europe/Moscow',
    'name' => 'EasyBilling',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm' => '@vendor/npm-asset',
    ],
    'components' => [
        'request' => [
            // !!! insert a secret key in the following (if it is empty) - this is required by cookie validation
            'cookieValidationKey' => 'gr-8o5PNjHUb_QO1bcwlkV-LqR36x4j7',
            'parsers' => [
                'application/json' => JsonParser::class
            ]
        ],
        'cache' => [
            'class' => yii\caching\FileCache::class,
        ],
        'staticCache' => [
            'class' => yii\caching\ArrayCache::class,
        ],
        'keyValueStorage' => [
            'class' => app\components\KeyValueStorage::class,
        ],
        'user' => [
            'identityClass' => app\models\User::class,
            'enableAutoLogin' => true,
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'mailer' => [
            'class' => yii\swiftmailer\Mailer::class,
            // send all mails to a file by default. You have to set
            // 'useFileTransport' to false and configure a transport
            // for the mailer to send real emails.
            'useFileTransport' => true,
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
                    ],
                ],
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['profile'],
                    'logFile' => '@runtime/logs/profile.log',
                    'exportInterval' => 1,
                ],
            ],
        ],
        'db' => $db,
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
//            'suffix' => '/',
            'normalizer' => [
                'class' => yii\web\UrlNormalizer::class,
                'normalizeTrailingSlash' => true,
                'collapseSlashes' => true,
            ],
            'rules' => $rules,
        ],
//        'recaptcha' => [
//            'class' => alexeevdv\recaptcha\Recaptcha::class,
//            'siteKey' => $params['credentials']['googleRecaptcha']['siteKey'],
//            'secret' => $params['credentials']['googleRecaptcha']['secret'],
//        ],
        'assetManager' => [
            'appendTimestamp' => true,
        ],
        'formatter' => [
            'class' => Formatter::class,
            'nullDisplay' => '—',
        ],
//        'xhprof' => [
//            'class' => 'app\components\XhprofComponent',
//            'enabled' => true, // только в режиме отладки
//            'xhprofRoot' => '/Users/alekseylaptev/xhprof',
//        ],
    ],
    'container' => [
        'definitions' => [
            yii\widgets\LinkPager::class => yii\bootstrap5\LinkPager::class,
            yii\widgets\ActiveForm::class => yii\bootstrap5\ActiveForm::class,
            yii\widgets\Breadcrumbs::class => yii\bootstrap5\Breadcrumbs::class,
        ],
    ],
    'modules' => [
        'api' => [
            'class' => app\modules\api\Module::class,
        ],
        'support' => [
            'class' => app\modules\support\Module::class,
        ],
        'admin' => [
            'class' => app\modules\admin\Module::class,
        ],
        'domain' => [
            'class' => app\modules\domain\Module::class,
        ],
    ],
    'params' => $params,
];

if (YII_DEBUG) {
    // configuration adjustments for 'dev' environment
    $config['bootstrap'][] = 'debug';
    $config['modules']['debug'] = [
        'class' => yii\debug\Module::class,
        // uncomment the following to add your IP if you are not connecting from localhost.
        'allowedIPs' => ['127.0.0.1', '::1', '*'],
    ];

    $config['bootstrap'][] = 'gii';
    $config['modules']['gii'] = [
        'class' => yii\gii\Module::class,
        // uncomment the following to add your IP if you are not connecting from localhost.
        'allowedIPs' => ['127.0.0.1', '::1', '*'],
    ];

//    $config['bootstrap'][] = 'xhprof';
//    $config['components']['xhprof'] = [
//        'class' => stevad\xhprof\XHProfComponent::class,
//        'libPath' => __DIR__ . '/../web/xhprof/xhprof_lib',
//        'htmlReportBaseUrl' => 'xhprof/xhprof_html',
//        'showOverlay' => true
//    ];


}

return $config;
