<?php

namespace api\Customer;

use app\components\ArrayHelper;
use app\components\common\AppCodeceptionUnit;
use app\components\helpers\HashHelper;
use app\components\helpers\JsonHelper;
use app\models\Customer;
use app\models\EventQueue;
use app\models\Product;
use app\models\Rate;
use app\models\Subscription;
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

    public function testCreateBatch()
    {
        $I = $this->tester;

        Customer::deleteAll(['project_id' => $this->projectId]);
        Transaction::deleteAll(['project_id' => $this->projectId]);
        Subscription::deleteAll(['project_id' => $this->projectId]);

        self::assertEquals(0, Customer::find()->where(['project_id' => $this->projectId])->count());
        self::assertEquals(0, Transaction::find()->where(['project_id' => $this->projectId])->count());
        self::assertEquals(0, Subscription::find()->where(['project_id' => $this->projectId])->count());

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

        $product = Product::find()->where(['name' => 'product_base', 'project_id' => $this->projectId])->one();
        $rate = Rate::find()->where(['project_id' => $this->projectId])->one();


        $cases = [
            [
                'params' => [
                    'customers' => [
                        [
                            'email' => 'customer1@example.com',
                            'phone' => '79990000001',
                            'external_id' => '100',
                            'contract_id' => '100',
                            'created_at' => '',
                            'balance' => 100,
                            'product_id' => $product->id,
                            'rate_id' => $rate->id,
                        ],
                        [
                            'email' => 'customer2@example.com',
                            'phone' => '79990000002',
                            'external_id' => '200',
                            'contract_id' => '200',
                            'created_at' => time() - 86400 * 365,
                            'balance' => 200,
                            'product_id' => $product->id,
                            'rate_id' => $rate->id,
                        ]
                    ],
                ],
                'code' => 200,
            ],
            [
                'params' => [
                    'customers' => [
                    ],
                ],
                'code' => 400,
            ],
            [
                'params' => [
                    'customers' => [
                        [
                            'email' => 'customer1@example.com',
                            'phone' => '79990000001',
                            'external_id' => '100',
                            'contract_id' => '100',
                            'created_at' => '',
                            'balance' => 100,
                            'product_id' => $product->id,
                            'rate_id' => $rate->id,
                        ],
                        [
                            'email' => 'customer2@example.com',
                            'phone' => '79990000002',
                            'external_id' => '200',
                            'contract_id' => '200',
                            'created_at' => time() - 86400 * 365,
                            'balance' => 200,
                            'product_id' => $product->id,
                            'rate_id' => $rate->id,
                        ]
                    ],
                ],
                'code' => 200,
            ],
            [
                'params' => [
                    'customers' => [
                        [
                            'email' => 'customer1@example.com',
                            'phone' => '79990000001',
                            'external_id' => '100',
                            'contract_id' => '100',
                            'created_at' => '',
                            'balance' => 100,
                            'product_id' => $product->id,
                            'rate_id' => $rate->id,
                        ],
                        [
                            'email' => 'customer3@example.com',
                            'phone' => '79990000003',
                            'external_id' => '200',
                            'contract_id' => '200',
                            'created_at' => time() - 86400 * 365,
                            'balance' => 300,
                            'product_id' => $product->id,
                            'rate_id' => $rate->id,
                        ]
                    ]
                ],
                'code' => 200,
            ],
            [
                'params' => [
                    'customers' => [
                        [
                            'phone' => '79990000001',
                            'external_id' => '100',
                            'contract_id' => '100',
                            'created_at' => '',
                            'product_id' => $product->id,
                        ],
                    ]
                ],
                'code' => 400,
            ],
        ];


        foreach ($cases as $case) {
            $params = $case['params'];

            $I->sendPost('/customer/create-batch', $params);
            $I->seeResponseCodeIs($case['code']);
            $I->seeResponseIsJson();
        }

        self::assertEquals(3, Customer::find()->where(['project_id' => $this->projectId])->count());
        self::assertEquals(3, Transaction::find()->where(['project_id' => $this->projectId])->count());
        self::assertEquals(3, Subscription::find()->where(['project_id' => $this->projectId])->count());
    }

    public function testCommon()
    {
        $I = $this->tester;

        Customer::deleteAll(['project_id' => $this->projectId]);
        EventQueue::deleteAll(['project_id' => $this->projectId]);

        self::assertEquals(0, Customer::find()->where(['project_id' => $this->projectId])->count());

        $cases = [
            [
                'params' => [
                ],
                'code' => 400
            ],
            [
                'params' => [
                    'email' => 'test1@billing.ru',
                    'phone' => '7999000001',
                ],
                'code' => 200
            ],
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
                    'email' => 'test3@billing.ru',
                    'phone' => '7999000003',
                ],
                'code' => 200
            ],
            [
                'params' => [
                    'email' => 'test4@billing.ru',
                    'phone' => '7999000004',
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

        self::assertEquals(4, EventQueue::find()->where(['project_id' => $this->projectId, 'event_id' => EventQueue::EVENT_REGISTER])->count());

        $I->sendGet('/customer/get-balance-list', $params);
        $I->seeResponseCodeIs($case['code']);
        $I->seeResponseIsJson();
    }

    public function testGetBalanceByEmail()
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
                'code' => 200,
                'balance' => 1000
            ],
            [
                'params' => [
                    'email' => 'bla@billing.ru',
                    'phone' => '7999000001',
                ],
                'code' => 400,
                'balance' => null
            ],
        ];

        foreach ($cases as $case) {
            $params = $case['params'];

            $I->sendPost('/customer', $params);
            $I->seeResponseCodeIs($case['code']);
            $I->seeResponseIsJson();

            Customer::updateAll(['balance' => $case['balance']], ['email' => $case['params']['email']]);

            $params = [
                'email' => $case['params']['email']
            ];
            $I->sendGet('/customer/get-balance-by-email', $params);
            $I->seeResponseCodeIs($case['code']);
            $I->seeResponseIsJson();

            $res = JsonHelper::decode($I->grabResponse());

            self::assertEquals($case['balance'], ArrayHelper::getValue($res, 'data.balance'));
        }
    }

    public function testGetInfo()
    {
        $I = $this->tester;

        self::assertEquals(0, Product::find()->where(['project_id' => $this->projectId])->count());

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

        $id = Customer::find()->select('id')->where(['project_id' => $this->projectId])->scalar();

        $cases = [
            [
                'params' => [
                    'email' => 'test1@billing.ru',
                    'phone' => '7999000001',
                ],
                'code' => 200,
                'balance' => 1000
            ],
            [
                'params' => [
                    'id' => $id,
                ],
                'code' => 200,
                'balance' => null
            ],
            [
                'params' => [
                    'external_id' => '123',
                ],
                'code' => 200,
                'balance' => null
            ],
            [
                'params' => [
                    'external_id' => '123111',
                ],
                'code' => 400,
                'balance' => null
            ],
            [
                'params' => [
                    'email' => 'bla@billing.ru',
                    'phone' => '7999000001',
                ],
                'code' => 400,
                'balance' => null
            ],
            [
                'params' => [
                    'email' => 'bla@billing.ru',
                    'phone' => '7999000001',
                    'is_ignore_find_error' => 1
                ],
                'code' => 200,
                'balance' => null
            ],
            [
                'params' => [
                    'email' => 'bla@billing.ru',
                    'phone' => '7999000001',
                    'is_ignore_find_error' => true
                ],
                'code' => 200,
                'balance' => null
            ],
        ];

        foreach ($cases as $case) {
            if (isset($case['params']['email'])) {
                Customer::updateAll(['balance' => $case['balance']], ['email' => $case['params']['email']]);
            }

            $params = $case['params'];
            $I->sendGet('/customer', $params);
            $I->seeResponseCodeIs($case['code']);
            $I->seeResponseIsJson();

            $res = JsonHelper::decode($I->grabResponse());

            self::assertEquals($case['balance'], ArrayHelper::getValue($res, 'data.balance'));
        }
    }
}