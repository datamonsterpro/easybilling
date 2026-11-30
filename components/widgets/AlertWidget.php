<?php
/**
 * Created by PhpStorm.
 * User: aleksey
 * Date: 16.07.17
 * Time: 16:26
 */

namespace app\components\widgets;

use app\components\common\AppWidget;

class AlertWidget extends AppWidget
{
    /** @var string  */
    public $class = 'success';

    /** @var string */
    public $message;

    public function run()
    {
        return $this->render('alertWidget', [
            'class' => $this->class,
            'message' => $this->message
        ]);
    }

}