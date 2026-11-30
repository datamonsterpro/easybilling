<?php
/**
 * Created by PhpStorm.
 * User: aleksey
 * Date: 11.05.18
 * Time: 17:04
 */

namespace app\commands;


use app\components\Logger;
use MatthiasMullie\Minify\JS;
use Yii;
use yii\console\Controller;

class MinifyController extends Controller
{

    public function actionIndex($isDebug = false)
    {
        $this->js($isDebug);
    }

    private function js($isDebug)
    {
        $items = [
//            [
//                'from' => Yii::getAlias('@app') . '/web/js/easybilling.js',
//                'to' => Yii::getAlias('@app') . '/web/js/easybilling.min.js'
//            ],
            [
                'from' => Yii::getAlias('@app') . '/web/js/easybilling_balance.js',
                'to' => Yii::getAlias('@app') . '/web/js/easybilling_balance.min.js'
            ],
            [
                'from' => Yii::getAlias('@app') . '/web/js/easybilling_payment_form.js',
                'to' => Yii::getAlias('@app') . '/web/js/easybilling_payment_form.min.js'
            ],
            [
                'from' => Yii::getAlias('@app') . '/web/js/easybilling_closing_doc.js',
                'to' => Yii::getAlias('@app') . '/web/js/easybilling_closing_doc.min.js'
            ],
            [
                'from' => Yii::getAlias('@app') . '/web/js/easybilling_transaction.js',
                'to' => Yii::getAlias('@app') . '/web/js/easybilling_transaction.min.js'
            ],
            [
                'from' => Yii::getAlias('@app') . '/web/js/easybilling_promised_payment.js',
                'to' => Yii::getAlias('@app') . '/web/js/easybilling_promised_payment.min.js'
            ],
            [
                'from' => Yii::getAlias('@app') . '/web/js/easybilling_click.js',
                'to' => Yii::getAlias('@app') . '/web/js/easybilling_click.min.js'
            ],
        ];

        foreach ($items as $item) {
            if ($isDebug) {
                if (!copy($item['from'], $item['to'])) {
                    Logger::error('Could not copy');
                }
            } else {
                $minifier = new JS($item['from']);
                $minifier->minify($item['to']);
            }
            Logger::trace($item['from'] . ' ' . filesize($item['from']) . ' > ' . $item['to'] . ' ' . filesize($item['to']));
        }
    }

}