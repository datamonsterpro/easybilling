<?php

namespace api\Subscription;

use app\components\common\AppCodeceptionUnit;
use app\components\helpers\HashHelper;
use app\models\Customer;
use app\models\Product;
use app\models\ProductInstance;
use app\models\Rate;
use app\models\Subscription;
use app\models\SubscriptionChangeLog;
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

    public function testSkipTransaction()
    {
        $I = $this->tester;

        self::assertEquals(0, Product::find()->where(['project_id' => $this->projectId])->count());

        $products = [
            [
                'name' => 'product_base',
                'purchase_type' => Product::PURCHASE_TYPE_SUBSCRIPTION,
                'is_auto_create_instance' => 1,
                'free_period' => 30,
                'is_default'=>1
            ],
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
            $model->is_default = $product['is_default'];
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

        $cases = [
            [
                'params' => [
                    'email' => 'test1@billing.ru',
                    'phone' => '7999000001',
                    'created_at' => time() - 86400 * 60
                ],
                'code' => 200
            ],
            [
                'params' => [
                    'email' => 'test2@billing.ru',
                    'phone' => '7999000002',
                    'created_at' => time() - 86400 * 60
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
                'transactions' => 1
            ],
            [
                'params' => [
                    'product_id' => Product::find()->select('id')->where(['name' => 'product_base'])->scalar(),
                    'rate_id' => Rate::find()->select('id')->where(['name' => 'product_base_t_2000'])->scalar(),
                    'customer_id' => Customer::find()->select('id')->where(['email' => 'test2@billing.ru'])->scalar(),
                    'skip_transaction_remaining_days' => 1
                ],
                'code' => 200,
                'transactions' => 0
            ],
        ];

        foreach ($cases as $case) {
            $params = $case['params'];

            $I->sendPost('/subscription', $params);
            $I->seeResponseCodeIs($case['code']);
            $I->seeResponseIsJson();

            self::assertEquals($case['transactions'], Transaction::find()->where(['customer_id' => $params['customer_id']])->count());
        }
    }

    public function testChangeRateCommon()
    {
        $I = $this->tester;

        self::assertEquals(0, Product::find()->where(['project_id' => $this->projectId])->count());

        $products = [
            [
                'name' => 'product_base',
                'purchase_type' => Product::PURCHASE_TYPE_SUBSCRIPTION,
                'is_auto_create_instance' => 1,
                'free_period' => 30,
                'is_default' => 1
            ],
            [
                'name' => 'product_phone',
                'purchase_type' => Product::PURCHASE_TYPE_SUBSCRIPTION,
                'is_auto_create_instance' => 0,
                'free_period' => 30,
                'is_default' => 0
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
            $model->is_default = $product['is_default'];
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

        $cases = [
            [
                'params' => [
                    'email' => 'test1@billing.ru',
                    'phone' => '7999000001',
                    'created_at' => time() - 86400 * 60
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
            [
                'params' => [
                    'product_id' => Product::find()->select('id')->where(['name' => 'product_base'])->scalar(),
                    'rate_id' => Rate::find()->select('id')->where(['name' => 'product_base_t_2000'])->scalar(),
                    'customer_id' => Customer::find()->select('id')->where(['email' => 'test1@billing.ru'])->scalar(),
                ],
                'code' => 200,
                'transactions' => [
                    [
                        'action_id' => Transaction::ACTION_ID_INCOME,
                        'amount' => Subscription::getRemainingAmount(Rate::find()->select('cost')->where(['name' => 'product_base_t_1000'])->scalar(), time())
                    ],
                    [
                        'action_id' => Transaction::ACTION_ID_OUTGOING,
                        'amount' => Subscription::getRemainingAmount(Rate::find()->select('cost')->where(['name' => 'product_base_t_2000'])->scalar(), time())
                    ]
                ]
            ],
        ];

        foreach ($cases as $case) {
            $params = $case['params'];

            $I->sendPost('/subscription', $params);
            $I->seeResponseCodeIs($case['code']);
            $I->seeResponseIsJson();

            foreach ($case['transactions'] as $transaction) {
                $exists = Transaction::find()->where(['action_id' => $transaction['action_id'], 'amount_abs' => $transaction['amount']])->exists();
                self::assertTrue($exists);
            }
        }
        self::assertEquals(3, Transaction::find()->where(['project_id' => $this->projectId])->count());
    }

    public function testChangeRateFreePeriod()
    {
        $I = $this->tester;

        self::assertEquals(0, Product::find()->where(['project_id' => $this->projectId])->count());

        $products = [
            [
                'name' => 'product_base',
                'purchase_type' => Product::PURCHASE_TYPE_SUBSCRIPTION,
                'is_auto_create_instance' => 1,
                'free_period' => 30,
                'is_default' => 1
            ],
            [
                'name' => 'product_phone',
                'purchase_type' => Product::PURCHASE_TYPE_SUBSCRIPTION,
                'is_auto_create_instance' => 0,
                'free_period' => 30,
                'is_default' => 0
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
            $model->is_default = $product['is_default'];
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

                ]
            ],
            [
                'params' => [
                    'product_id' => Product::find()->select('id')->where(['name' => 'product_base'])->scalar(),
                    'rate_id' => Rate::find()->select('id')->where(['name' => 'product_base_t_2000'])->scalar(),
                    'customer_id' => Customer::find()->select('id')->where(['email' => 'test1@billing.ru'])->scalar(),
                ],
                'code' => 200,
                'transactions' => [

                ]
            ],
        ];

        foreach ($cases as $case) {
            $params = $case['params'];

            $I->sendPost('/subscription', $params);
            $I->seeResponseCodeIs($case['code']);
            $I->seeResponseIsJson();
        }

        self::assertEquals(0, Transaction::find()->where(['project_id' => $this->projectId])->count());
    }

    public function testDelete()
    {
        $I = $this->tester;

        self::assertEquals(0, Product::find()->where(['project_id' => $this->projectId])->count());

        $products = [
            [
                'name' => 'product_base',
                'purchase_type' => Product::PURCHASE_TYPE_SUBSCRIPTION,
                'is_auto_create_instance' => 1,
                'free_period' => 7,
                'is_default' => 1,
            ],
            [
                'name' => 'product_phone',
                'purchase_type' => Product::PURCHASE_TYPE_SUBSCRIPTION,
                'is_auto_create_instance' => 0,
                'free_period' => 14,
                'is_default' => 0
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
            $model->is_default = $product['is_default'];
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

        $cases = [
            [
                'params' => [
                    'email' => 'test1@billing.ru',
                    'phone' => '7999000001',
                    'created_at' => time() - 86400 * 60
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

        $subsription = Subscription::find()->where(['project_id' => $this->projectId])->one();

        $cases = [
            [
                'id' => 1,
                'customer_id' => $subsription->customer_id,
                'code' => 400
            ],
            [
                'id' => $subsription->id,
                'customer_id' => 1,
                'code' => 400
            ],
            [
                'id' => $subsription->id,
                'customer_id' => $subsription->customer_id,
                'code' => 200
            ],
            [
                'id' => $subsription->id,
                'customer_id' => $subsription->customer_id,
                'code' => 400
            ],
        ];


        foreach ($cases as $case) {
            $params = [
                'customer_id' => $case['customer_id'],
                'id' => $case['id'],
            ];
            $I->sendDelete('/subscription', $params);
            $I->seeResponseCodeIs($case['code']);
            $I->seeResponseIsJson();
        }

    }

    public function testCommon()
    {
        $I = $this->tester;

        self::assertEquals(0, Product::find()->where(['project_id' => $this->projectId])->count());

        $products = [
            [
                'name' => 'product_base',
                'purchase_type' => Product::PURCHASE_TYPE_SUBSCRIPTION,
                'is_auto_create_instance' => 1,
                'free_period' => 7,
                'is_default' => 1,
            ],
            [
                'name' => 'product_phone',
                'purchase_type' => Product::PURCHASE_TYPE_SUBSCRIPTION,
                'is_auto_create_instance' => 0,
                'free_period' => 14,
                'is_default' => 0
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
            $model->is_default = $product['is_default'];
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

        $cases = [
            [
                'params' => [
                    'email' => 'test1@billing.ru',
                    'phone' => '7999000001',
                ],
                'code' => 200
            ],
            [
                'params' => [
                    'email' => 'test2@billing.ru',
                    'phone' => '7999000002',
                    'external_id' => '123',
                    'contract_id' => '456'
                ],
                'code' => 200
            ],
            [
                'params' => [
                    'email' => 'old@billing.ru',
                    'phone' => '7999000003',
                    'created_at' => time() - (86400 * 30)
                ],
                'code' => 200
            ]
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
                'code' => 200
            ],
            [
                'params' => [
                    'product_id' => Product::find()->select('id')->where(['name' => 'product_base'])->scalar(),
                    'rate_id' => Rate::find()->select('id')->where(['name' => 'product_base_t_1000'])->scalar(),
                    'customer_id' => Customer::find()->select('id')->where(['email' => 'test1@billing.ru'])->scalar(),
                ],
                'code' => 400
            ],
            [
                'params' => [
                    'product_id' => Product::find()->select('id')->where(['name' => 'product_base'])->scalar(),
                    'rate_id' => Rate::find()->select('id')->where(['name' => 'product_base_t_1000'])->scalar(),
                    'customer_id' => Customer::find()->select('id')->where(['email' => 'test1@billing.ru'])->scalar(),
                    'skip_duplicate_error' => 1
                ],
                'code' => 200
            ],
            [
                'params' => [
                    'product_id' => Product::find()->select('id')->where(['name' => 'product_base'])->scalar(),
                    'rate_id' => Rate::find()->select('id')->where(['name' => 'product_base_t_1000'])->scalar(),
                    'customer_id' => Customer::find()->select('id')->where(['email' => 'test1@billing.ru'])->scalar(),
                ],
                'code' => 400
            ],
            [
                'params' => [
                    'product_id' => Product::find()->select('id')->where(['name' => 'product_base'])->scalar(),
                    'rate_id' => Rate::find()->select('id')->where(['name' => 'product_base_t_2000'])->scalar(),
                    'customer_id' => Customer::find()->select('id')->where(['email' => 'test1@billing.ru'])->scalar(),
                ],
                'code' => 200
            ],
            [
                'params' => [
                    'product_id' => Product::find()->select('id')->where(['name' => 'product_base'])->scalar(),
                    'rate_id' => Rate::find()->select('id')->where(['name' => 'product_base_t_2000'])->scalar(),
                    'customer_id' => Customer::find()->select('id')->where(['email' => 'test2@billing.ru'])->scalar(),
                ],
                'code' => 200
            ],
            [
                'params' => [
                    'product_id' => Product::find()->select('id')->where(['name' => 'product_phone'])->scalar(),
                    'rate_id' => Rate::find()->select('id')->where(['name' => 'product_base_t_1000'])->scalar(),
                    'customer_id' => Customer::find()->select('id')->where(['email' => 'test1@billing.ru'])->scalar(),
                ],
                'code' => 400
            ],
            [
                'params' => [
                    'product_id' => Product::find()->select('id')->where(['name' => 'product_base'])->scalar(),
                    'rate_id' => Rate::find()->select('id')->where(['name' => 'product_base_t_2000'])->scalar(),
                    'customer_id' => Customer::find()->select('id')->where(['email' => 'old@billing.ru'])->scalar(),
                ],
                'code' => 200
            ],
            [
                'params' => [
                    'product_id' => 123,
                    'rate_id' => Rate::find()->select('id')->where(['name' => 'product_base_t_2000'])->scalar(),
                    'customer_id' => Customer::find()->select('id')->where(['email' => 'old@billing.ru'])->scalar(),
                ],
                'code' => 400
            ],
            [
                'params' => [
                    'product_id' => Product::find()->select('id')->where(['name' => 'product_base'])->scalar(),
                    'rate_id' => 123,
                    'customer_id' => Customer::find()->select('id')->where(['email' => 'old@billing.ru'])->scalar(),
                ],
                'code' => 400
            ],
            [
                'params' => [
                    'product_id' => Product::find()->select('id')->where(['name' => 'product_base'])->scalar(),
                    'rate_id' => Rate::find()->select('id')->where(['name' => 'product_base_t_2000'])->scalar(),
                    'customer_id' => 123,
                ],
                'code' => 400
            ],
        ];

        foreach ($cases as $case) {
            $params = $case['params'];

            $I->sendPost('/subscription', $params);
            $I->seeResponseCodeIs($case['code']);
            $I->seeResponseIsJson();
        }

        $customers = Customer::find()->where(['project_id' => $this->projectId])->all();
        foreach ($customers as $customer) {
            $params = [
                'customer_id' => $customer->id,
            ];
            $I->sendGet('/subscription', $params);
            $I->seeResponseCodeIs(200);
            $I->seeResponseIsJson();
        }

        $params = [
            'customer_id' => 'bla',
        ];
        $I->sendGet('/subscription', $params);
        $I->seeResponseCodeIs(400);
        $I->seeResponseIsJson();

        self::assertEquals(3, ProductInstance::find()->where(['project_id' => $this->projectId, 'is_auto_created' => 1])->count());


//        self::assertEquals(4, SubscriptionChangeLog::find()->where(['project_id' => $this->projectId])->count());

    }
}