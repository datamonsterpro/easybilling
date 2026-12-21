<?php

namespace app\commands;

use app\components\Logger;
use yii\console\Controller;
use OpenApi\Generator;

class SwaggerController extends Controller
{

    public function actionBuild()
    {
        $sources = [
            \Yii::getAlias('@app/modules/api') . '/controllers/CustomerController.php',
            \Yii::getAlias('@app/modules/api') . '/controllers/ProductInstanceController.php',
            \Yii::getAlias('@app/modules/api') . '/controllers/PromisedPaymentController.php',
            \Yii::getAlias('@app/modules/api') . '/controllers/SubscriptionController.php',
            \Yii::getAlias('@app/modules/api') . '/controllers/TransactionController.php',
            \Yii::getAlias('@app/modules/api') . '/controllers/AccountController.php',
            \Yii::getAlias('@app/modules/api') . '/controllers/CardPaymentMethodController.php',
            \Yii::getAlias('@app/modules/api') . '/controllers/InvoicePaymentMethodController.php',
            \Yii::getAlias('@app/modules/api') . '/controllers/PaymentFormMethodController.php',
            \Yii::getAlias('@app/modules/api') . '/controllers/ClosingDocController.php',
            \Yii::getAlias('@app/modules/api') . '/controllers/RateController.php',
            \Yii::getAlias('@app/modules/api') . '/controllers/DiscountController.php',
            \Yii::getAlias('@app/modules/api') . '/controllers/ProductController.php',
            \Yii::getAlias('@app/modules/api') . '/controllers/EmailEventLogController.php',
            \Yii::getAlias('@app/modules/api') . '/controllers/ClickController.php',
            \Yii::getAlias('@app/modules/api') . '/controllers/EmailEventController.php',
//            \Yii::getAlias('@app/models') . '/Customer.php',
//            \Yii::getAlias('@app/modules/api') . '/controllers/DefaultController.php',
        ];
        $openapi = new Generator();
        $openapi->setVersion('3.1.0');
        $output = \Yii::getAlias('@app/web/docs/api_v1.json');
        $content = $openapi->generate($sources)->toJson();

        Logger::trace('len:' . strlen($content));

        file_put_contents($output, $content);
    }

}