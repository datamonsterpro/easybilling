<?php
/**
 * @var \omnilight\scheduling\Schedule $schedule
 */

$chunks = explode('=', $_SERVER['argv']['3']);
$task = (int)$chunks[1];

switch ($task) {
    case 100:
        $schedule->command('processing/calc-balance')->everyMinute()->withoutOverlapping();
        break;
    case 200:
        $schedule->command('processing/subscriptions-free')->dailyAt('06:00')()->withoutOverlapping();
        break;
    case 300:
        $schedule->command('processing/subscriptions-paid')->dailyAt('06:00')->withoutOverlapping();
        break;
    case 400:
        $schedule->command('processing/promised-payments')->dailyAt('06:00')->withoutOverlapping();
        break;
    case 510:
        $schedule->command('email-event/process-event')->everyMinute()->withoutOverlapping();
        break;
    case 520:
        $schedule->command('email-event/process-log')->everyMinute()->withoutOverlapping();
        break;
    case 900:
        $schedule->command('cleaner/run')->everyMinute()->withoutOverlapping();
        break;

}