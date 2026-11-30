<?php
/**
 * Created by PhpStorm.
 * User: aleksey
 * Date: 04.06.17
 * Time: 16:12
 */

namespace app\components\widgets;

use app\components\common\AppWidget;
use Yii;

class FormButtonsWidget extends AppWidget
{
    public $updateText;
    public $createText;

    public $id;

    public $customButtons = [];

    public function run()
    {
        if (!$this->createText) {
            $this->createText = 'Создать';
        }

        if (!$this->updateText) {
            $this->updateText = 'Сохранить';
        }

        if (!$this->id) {
            $this->id = uniqid();
        }

        $isNewRecord = Yii::$app->controller->action->id == 'create';

        return $this->render('formButtonsWidget', [
            'isNewRecord' => $isNewRecord,
            'createText' => $this->createText,
            'updateText' => $this->updateText,
            'customButtons'=> $this->customButtons,
            'id' => $this->id
        ]);
    }
}