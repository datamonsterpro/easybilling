<?php

if (extension_loaded('xhprof')) {
    xhprof_enable(XHPROF_FLAGS_CPU + XHPROF_FLAGS_MEMORY);
}

$params = require __DIR__ . '/../config/params.php';
$debug = in_array($_SERVER['HTTP_HOST'], $params['devHosts']);

$debug = true;

defined('YII_DEBUG') or define('YII_DEBUG', $debug);
defined('YII_ENV') or define('YII_ENV', 'dev');
define('YII_START_TS', microtime(1));

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../vendor/yiisoft/yii2/Yii.php';

$config = require __DIR__ . '/../config/web.php';

(new yii\web\Application($config))->run();

if (extension_loaded('xhprof')) {
    $data = xhprof_disable();
    include_once '/Users/alekseylaptev/xhprof/xhprof_lib/utils/xhprof_lib.php';
    include_once '/Users/alekseylaptev/xhprof/xhprof_lib/utils/xhprof_runs.php';
    $runs = new XHProfRuns_Default();
    $runId = $runs->save_run($data, 'yii2');
}