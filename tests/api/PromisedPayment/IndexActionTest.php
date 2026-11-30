<?php

namespace api\PromisedPayment;

use app\components\common\AppCodeceptionUnit;
use app\components\helpers\HashHelper;
use app\models\Customer;
use app\models\Product;
use app\models\PromisedPayment;
use app\models\Rate;
use app\models\TgstatPost;
use app\models\Transaction;

/**
 * Class IndexActionTest
 * @package api\Common
 */
class IndexActionTest extends AppCodeceptionUnit
{
    /**
     * @var \ApiTester
     */
    protected $tester;

    public function testCommon()
    {
        $I = $this->tester;

        Customer::deleteAll(['project_id' => $this->projectId]);

        self::assertEquals(0, Customer::find()->where(['project_id' => $this->projectId])->count());

        $cases = [
            [
                'params' => [
                    'email' => 'test1@billing.ru',
                    'phone' => '7999000001',
                ],
                'code' => 200
            ],
        ];

        foreach ($cases as $case) {
            $params = $case['params'];

            $I->sendPost('/customer', $params);
            $I->seeResponseCodeIs($case['code']);
            $I->seeResponseIsJson();


            if ($case['code'] === 200) {
                $id = $I->grabDataFromResponseByJsonPath('data.id')[0];
                $customer = Customer::findOne(['id' => $id, 'project_id' => $this->projectId]);
                self::assertEquals($id, $customer->id);
                self::assertTrue($customer->day_created_at > 100000);
//            self::assertTrue($customer->week_created_at > 0);
                self::assertTrue($customer->month_created_at > 100000);
                self::assertTrue($customer->year_created_at > 100000);
            }

        }

        $products = [
            [
                'name' => 'product_base',
                'purchase_type' => Product::PURCHASE_TYPE_SUBSCRIPTION,
                'is_auto_create_instance' => 1,
                'free_period' => 7
            ],
            [
                'name' => 'product_phone',
                'purchase_type' => Product::PURCHASE_TYPE_SUBSCRIPTION,
                'is_auto_create_instance' => 0,
                'free_period' => 14
            ]
        ];

        $rates = [
            [
                'name' => 't_1000',
                'cost' => 1000
            ],
            [
                'name' => 't_2000',
                'cost' => 2000
            ]
        ];

        foreach ($products as $product) {
            $model = new Product();
            $model->user_id = $this->userId;
            $model->project_id = $this->projectId;
            $model->is_auto_create_instance = $product['is_auto_create_instance'];
            $model->name = $product['name'];
            $model->code = HashHelper::getUuid4Hash();
            $model->is_active = 1;
            $model->purchase_type = $product['purchase_type'];
            $model->free_period = $product['free_period'];
            self::assertTrue($model->save());

            foreach ($rates as $key => $rate) {
                $modelRate = new Rate();
                $modelRate->user_id = $this->userId;
                $modelRate->project_id = $this->projectId;
                $modelRate->is_active = 1;
                $modelRate->is_hidden = 0;
                $modelRate->payment_period = 31;
                $modelRate->is_default = $key === 0 ? 1 : 0;
                $modelRate->code = HashHelper::getUuid4Hash();
                $modelRate->name = $product['name'] . '_' . $rate['name'];
                $modelRate->cost = $rate['cost'];
                $modelRate->product_id = $model->id;
                $modelRate->save();
                self::assertTrue($modelRate->save());
            }
        }

        $promisedPayment = new PromisedPayment();
        $promisedPayment->user_id = $this->userId;
        $promisedPayment->name = 'test';
        $promisedPayment->project_id = $this->projectId;
        $promisedPayment->period = 7;
        $promisedPayment->transaction_min_period = 0;
        $promisedPayment->is_active = 1;
        $promisedPayment->amount_min = 100;
        $promisedPayment->amount_max = 10000;
        $promisedPayment->save();
        self::assertTrue($promisedPayment->save());

        //--------

        $customerId = Customer::find()->select('id')->where(['email' => 'test1@billing.ru'])->scalar();

        $params = [
            'customer_id' => Customer::find()->select('id')->where(['email' => 'test1@billing.ru'])->scalar(),
            'promised_payment_id' => $promisedPayment->id,
        ];

        $I->sendGet('/promised-payment/get-affordable-promised-payment', $params);
        $I->seeResponseCodeIs(200);
        $I->seeResponseContains('"is_available":false');
        $I->seeResponseContains('Баланс положительный');

        Customer::updateAll(['balance' => -100], ['id' => $customerId]);

        $params = [
            'customer_id' => Customer::find()->select('id')->where(['email' => 'test1@billing.ru'])->scalar(),
            'promised_payment_id' => $promisedPayment->id,
        ];

        $I->sendGet('/promised-payment/get-affordable-promised-payment', $params);
        $I->seeResponseCodeIs(200);
        $I->seeResponseContains('"is_available":true');
        $I->seeResponseContains('110');

        $cases = [
            [
                'model' => [
                    'transaction_min_period' => 0
                ],
                'params' => [
                    'customer_id' => Customer::find()->select('id')->where(['email' => 'test1@billing.ru'])->scalar(),
                    'promised_payment_id' => $promisedPayment->id,
                    'amount' => 1000
                ],
                'code' => 200
            ],
            [
                'model' => [
                    'transaction_min_period' => 0
                ],
                'params' => [
                    'customer_id' => 1,
                    'promised_payment_id' => $promisedPayment->id,
                    'amount' => 1000
                ],
                'code' => 200
            ],
            [
                'model' => [
                    'transaction_min_period' => 0
                ],
                'params' => [
                    'customer_id' => Customer::find()->select('id')->where(['email' => 'test1@billing.ru'])->scalar(),
                    'promised_payment_id' => rand(100000, 9999999),
                    'amount' => 1000
                ],
                'code' => 400
            ],
            [
                'model' => [
                    'transaction_min_period' => 0
                ],
                'params' => [
                    'customer_id' => Customer::find()->select('id')->where(['email' => 'test1@billing.ru'])->scalar(),
                    'promised_payment_id' => $promisedPayment->id,
                    'amount' => 50
                ],
                'code' => 400
            ],
            [
                'model' => [
                    'transaction_min_period' => 0
                ],
                'params' => [
                    'customer_id' => Customer::find()->select('id')->where(['email' => 'test1@billing.ru'])->scalar(),
                    'promised_payment_id' => $promisedPayment->id,
                    'amount' => 10000000
                ],
                'code' => 400
            ],
            [
                'model' => [
                    'transaction_min_period' => 60
                ],
                'params' => [
                    'customer_id' => Customer::find()->select('id')->where(['email' => 'test1@billing.ru'])->scalar(),
                    'promised_payment_id' => $promisedPayment->id,
                    'amount' => 1000
                ],
                'code' => 400
            ],
        ];

        foreach ($cases as $case) {
            PromisedPayment::updateAll($case['model'], ['id' => $case['params']['promised_payment_id']]);
            $params = $case['params'];
            $I->sendPost('/promised-payment', $params);
            $I->seeResponseCodeIs($case['code']);
            $I->seeResponseIsJson();
        }

        $params = [
            'customer_id' => Customer::find()->select('id')->where(['email' => 'test1@billing.ru'])->scalar(),
            'promised_payment_id' => $promisedPayment->id,
        ];

        $I->sendGet('/promised-payment/get-affordable-promised-payment', $params);
        $I->seeResponseCodeIs(200);
        $I->seeResponseContains('"is_available":false');

    }
}