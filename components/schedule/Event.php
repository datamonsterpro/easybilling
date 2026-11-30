<?php

namespace app\components\schedule;

use yii\base\Application;

class Event extends \omnilight\scheduling\Event
{

    protected function runCommandInForeground(Application $app)
    {
        $command = trim($this->buildCommand(), '& ');
        $command = trim(str_replace('> /dev/null', '', $command));
//        (new Process([$command], dirname($app->request->getScriptFile()), null, null, null))->run();
        Process::fromShellCommandline($command, dirname($app->request->getScriptFile()), null, null, null)->run();
        $this->callAfterCallbacks($app);
    }

}