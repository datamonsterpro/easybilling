<?php

namespace app\components\widgets;

use app\components\common\AppWidget;
use app\models\AccessToken;
use app\models\Customer;
use app\models\Product;
use app\models\Rate;
use app\models\Transaction;
use app\models\User;

class QuickStartWidget extends AppWidget
{

    /**
     * @var User
     */
    private $user;

    public function run()
    {
        $this->user = User::findOne($this->userId);
        $data = $this->getData();
        $isVisible = $this->isVisible();
        if ($isVisible) {
            $content = $this->render('quickStartWidget', ['data' => $data]);
        } else {
            $content = null;
        }
        return $content;
    }

    private function isVisible()
    {
        return true;
    }

    private function getData()
    {

        $result = [
            [
                'task' => 'Создайте активные продукты',
                'section' => [
                    'title' => 'Продукты / Продукты',
                    'url' => '/product/'
                ],
                'isChecked' => $this->checkProducts(),
                'isVisible' => true
            ],
            [
                'task' => 'Задайте продукт по умолчанию',
                'section' => [
                    'title' => 'Основное / Продукты',
                    'url' => '/product/'
                ],
                'isChecked' => $this->checkProductDefault(),
                'isVisible' => true
            ],

            [
                'task' => 'Создайте активные тарифы',
                'section' => [
                    'title' => 'Основное / Тарифы',
                    'url' => '/rate/'
                ],
                'isChecked' => $this->checkRates(),
                'isVisible' => true
            ],
            [
                'task' => 'Задайте тариф по умолчанию',
                'section' => [
                    'title' => 'Основное / Тарифы',
                    'url' => '/rate/'
                ],
                'isChecked' => $this->checkRateDefault(),
                'isVisible' => true
            ],
            [
                'task' => 'Создайте токен для api',
                'section' => [
                    'title' => 'API / Токены',
                    'url' => '/access-token'
                ],
                'isChecked' => $this->checkTokens(),
                'isVisible' => true
            ],

            [
                'task' => 'Создайте клиента по api',
                'section' => [
                    'title' => 'Основное / Клиенты',
                    'url' => '/customer/'
                ],
                'isChecked' => $this->checkCustomers(),
                'isVisible' => true
            ],
            [
                'task' => 'Передайте платеж по api',
                'section' => [
                    'title' => 'Основное / Транзакции',
                    'url' => '/transaction'
                ],
                'isChecked' => $this->checkPayment(),
                'isVisible' => true
            ],
        ];


        return $result;
    }

    private function checkProducts()
    {
        return Product::find()->where(['project_id' => $this->projectId, 'is_active' => 1])->exists();
    }

    private function checkRates()
    {
        return Rate::find()->where(['project_id' => $this->projectId, 'is_active' => 1])->exists();
    }

    private function checkRateDefault()
    {
        return Rate::find()->where(['project_id' => $this->projectId, 'is_active' => 1, 'is_default' => 1])->exists();
    }

    private function checkProductDefault()
    {
        return Product::find()->where(['project_id' => $this->projectId, 'is_active' => 1, 'is_default' => 1])->exists();
    }

    private function checkCustomers()
    {
        return Customer::find()->where(['project_id' => $this->projectId])->exists();
    }

    private function checkTokens()
    {
        return AccessToken::find()->where(['project_id' => $this->projectId, 'is_active' => 1])->exists();
    }

    private function checkPayment()
    {
        return Transaction::find()->where(['project_id' => $this->projectId, 'action_id' => Transaction::ACTION_ID_INCOME, 'type_id' => Transaction::TYPE_ID_REAL])->exists();
    }

}