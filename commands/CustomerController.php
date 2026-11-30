<?php

namespace app\commands;

use app\components\Logger;
use app\models\Customer;
use yii\console\Controller;

class CustomerController extends Controller
{

    public function actionDeleteAll($projectId)
    {
        $customers = Customer::findAll(['project_id' => $projectId]);
        $count = count($customers);
        Logger::trace('Found ' . $count);
        foreach ($customers as $key => $customer) {
            Logger::trace($key . '/ ' . $count);
            $customer->delete();
        }
    }

}