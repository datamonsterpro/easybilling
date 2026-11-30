<?php

namespace api\Processing;

use app\components\common\AppCodeceptionUnit;
use app\components\helpers\ConsoleHelper;
use app\components\helpers\HashHelper;
use app\models\Customer;
use app\models\CustomerDiscount;
use app\models\Log;
use app\models\Product;
use app\models\ProductDiscount;
use app\models\Rate;
use app\models\Subscription;
use app\models\Transaction;

class ProductDiscountTestTest extends AppCodeceptionUnit
{

    public function testCommon()
    {
        $I = $this->tester;

        self::assertEquals(0, Product::find()->where(['project_id' => $this->projectId])->count());

        $products = [
            [
                'name' => 'product_base',
                'purchase_type' => Product::PURCHASE_TYPE_SUBSCRIPTION,
                'is_auto_create_instance' => 1,
                'free_period' => 30
            ],
            [
                'name' => 'product_phone',
                'purchase_type' => Product::PURCHASE_TYPE_SUBSCRIPTION,
                'is_auto_create_instance' => 0,
                'free_period' => 30
            ]
        ];

        $rates = [
            [
                'name' => 't_1000',
                'cost' => 1000
            ],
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

            $discount = new ProductDiscount();
            $discount->user_id = $this->userId;
            $discount->project_id = $this->projectId;
            $discount->product_id = $model->id;
            $discount->period = 3;
            $discount->discount = 10;
            $discount->is_active = 1;
            $discount->save();
            self::assertTrue($discount->save());
        }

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
            $id = $I->grabDataFromResponseByJsonPath('data.id')[0];

            if ($case['code'] === 200) {
                $customer = Customer::findOne(['id' => $id, 'project_id' => $this->projectId]);
            }

            self::assertEquals($id, $customer->id);
            self::assertTrue($customer->day_created_at > 100000);
//            self::assertTrue($customer->week_created_at > 0);
            self::assertTrue($customer->month_created_at > 100000);
            self::assertTrue($customer->year_created_at > 100000);
        }

        $cases = [
            [
                'params' => [
                    'product_id' => Product::find()->select('id')->where(['name' => 'product_base'])->scalar(),
                    'rate_id' => Rate::find()->select('id')->where(['name' => 'product_base_t_1000'])->scalar(),
                    'customer_id' => Customer::find()->select('id')->where(['email' => 'test1@billing.ru'])->scalar(),
                ],
                'code' => 200,
                'transactions' => [
                    [
                        'action_id' => Transaction::ACTION_ID_OUTGOING,
                        'amount' => Subscription::getRemainingAmount(Rate::find()->select('cost')->where(['name' => 'product_base_t_1000'])->scalar(), time())
                    ]
                ]
            ],
        ];

        foreach ($cases as $case) {
            $params = $case['params'];

            $I->sendPost('/subscription', $params);
            $I->seeResponseCodeIs($case['code']);
            $I->seeResponseIsJson();
        }

        $customer = Customer::find()->select('id')->where(['email' => 'test1@billing.ru'])->one();

        $cases = [
            [
                'params' => [
                    'customer_id' => $customer->id,
//                    'product_id' => Product::find()->select('id')->where(['name' => 'product_base'])->scalar(),
                    'type_id' => Transaction::TYPE_ID_REAL,
                    'action_id' => Transaction::ACTION_ID_INCOME,
                    'payment_type_id' => Transaction::PAYMENT_TYPE_ID_CARD,
                    'external_transaction_id' => 'ABC123',
                    'comment' => 'test',
                    'amount' => 3000
                ],
                'code' => 200
            ],
        ];

        foreach ($cases as $case) {
            $params = $case['params'];

            $I->sendPost('/transaction', $params);
            $I->seeResponseCodeIs($case['code']);
            $I->seeResponseIsJson();
        }

        /**
         * @var $customerDiscount CustomerDiscount
         */

        $customerDiscount = CustomerDiscount::find()->where(['customer_id' => $customer->id])->one();

        self::assertEquals(100, $customerDiscount->discount_amount);
        self::assertEquals(10, $customerDiscount->discount_percent);

        Subscription::updateAll(['is_free_period' => 0, 'debiting_date_at' => time() - 3600]);

        ConsoleHelper::yiiCommand('processing/subscriptions-paid ' . $this->projectId);
        ConsoleHelper::yiiCommand('processing/subscriptions-paid ' . $this->projectId);
//
//        self::assertEquals(0, Subscription::find()->where(['project_id' => $this->projectId, 'is_free_period' => 1])->count());

        self::assertEquals(3, Transaction::find()->where(['project_id' => $this->projectId])->count());
        self::assertEquals(1, Transaction::find()
            ->andWhere(['project_id' => $this->projectId, 'amount' => 100])
            ->andWhere(['>=', 'customer_discount_id', 0])
            ->count());

        self::assertEquals(0, Log::find()->count());
    }


}