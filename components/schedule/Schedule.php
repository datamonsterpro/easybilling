<?php

namespace app\components\schedule;

use app\components\schedule\Event;

class Schedule extends \omnilight\scheduling\Schedule
{
    public function exec($command)
    {
        $this->_events[] = $event = new Event($this->_mutex, $command);
        return $event;
    }

}