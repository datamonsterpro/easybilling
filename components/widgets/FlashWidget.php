<?php

namespace app\components\widgets;

use app\components\common\AppWidget;
use Yii;

class FlashWidget extends AppWidget
{
    public function run()
    {
        $messages = [];

        foreach (Yii::$app->session->getAllFlashes() as $class => $groups) {
            if (is_array($groups)) {
                foreach ($groups as $message) {
                    if (is_string($message)) {
                        $messages[] = [
                            'class' => $class,
                            'message' => $message,
                        ];
                    }

                    if (is_array($message)) {
                        if ($class === 'model_errors') {
                            foreach ($message as $attr => $errors) {
                                foreach ($errors as $error) {
                                    $messages[] = [
                                        'class' => 'danger',
                                        'message' => $attr . ': ' . $error,
                                    ];
                                }
                            }
                        } else {
                            $messages[] = [
                                'class' => $class,
                                'message' => implode("<br>", $message),
                            ];
                        }


                    }
                }
            }
        }

        return $this->render('flashWidget', ['messages' => $messages]);
    }
}