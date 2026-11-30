<?php

namespace api\Transaction;

use app\components\common\AppCodeceptionUnit;
use app\components\helpers\HashHelper;
use app\models\CardPaymentMethod;
use app\models\Customer;
use app\models\InvoiceLog;
use app\models\Log;
use app\models\PaymentFormMethod;
use app\models\Product;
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

    public function testOutgoing()
    {
        $I = $this->tester;

        Customer::deleteAll(['project_id' => $this->projectId]);
        Transaction::deleteAll(['project_id' => $this->projectId]);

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
                'free_period' => 7,
                'is_default' => 1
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

        //--------

        $cases = [
            [
                'params' => [
                    'customer_id' => Customer::find()->select('id')->where(['email' => 'test1@billing.ru'])->scalar(),
                    'product_id' => Product::find()->select('id')->where(['name' => 'product_base'])->scalar(),
                    'rate_id' => Rate::find()->select('id')->where(['name' => 'product_base_t_1000'])->scalar(),
                    'type_id' => Transaction::TYPE_ID_REAL,
                    'action_id' => Transaction::ACTION_ID_OUTGOING,
                    'payment_type_id' => Transaction::PAYMENT_TYPE_ID_CARD,
                    'category_id' => Transaction::CATEGORY_ID_OUTGOING_SUBSCRIPTION,
                    'external_transaction_id' => 'ABC123',
                    'comment' => 'test',
                    'amount' => 100.34
                ],
                'code' => 200
            ],
            [
                'params' => [
                    'customer_id' => Customer::find()->select('id')->where(['email' => 'test1@billing.ru'])->scalar(),
                    'product_id' => Product::find()->select('id')->where(['name' => 'product_base'])->scalar(),
                    'rate_id' => Rate::find()->select('id')->where(['name' => 'product_base_t_1000'])->scalar(),
                    'type_id' => Transaction::TYPE_ID_REAL,
                    'action_id' => Transaction::ACTION_ID_OUTGOING,
                    'payment_type_id' => Transaction::PAYMENT_TYPE_ID_CARD,
                    'category_id' => Transaction::CATEGORY_ID_OUTGOING_SUBSCRIPTION,
                    'external_transaction_id' => 'ABC123',
                    'comment' => 'test',
                    'amount' => 100.34
                ],
                'code' => 400
            ],
        ];

        foreach ($cases as $case) {
            $params = $case['params'];

            $I->sendPost('/transaction/outgoing', $params);
            $I->seeResponseCodeIs($case['code']);
            $I->seeResponseIsJson();
        }
    }

    public function testIncome()
    {
        $I = $this->tester;

        Customer::deleteAll(['project_id' => $this->projectId]);
        InvoiceLog::deleteAll(['project_id' => $this->projectId]);
        PaymentFormMethod::deleteAll(['project_id' => $this->projectId]);
        CardPaymentMethod::deleteAll(['project_id' => $this->projectId]);
        Transaction::deleteAll(['project_id' => $this->projectId]);

        self::assertEquals(0, Customer::find()->where(['project_id' => $this->projectId])->count());
        self::assertEquals(0, InvoiceLog::find()->where(['project_id' => $this->projectId])->count());
        self::assertEquals(0, CardPaymentMethod::find()->where(['project_id' => $this->projectId])->count());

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

        $cardPaymentMethod = new CardPaymentMethod();
        $cardPaymentMethod->user_id = $this->userId;
        $cardPaymentMethod->project_id = $this->projectId;
        $cardPaymentMethod->is_active = 1;
        $cardPaymentMethod->name = 'test';
        $cardPaymentMethod->service_id = CardPaymentMethod::SERVICE_YOOKASSA;
        $cardPaymentMethod->currency = 'RUB';
        $cardPaymentMethod->shop_id = '827796';
        $cardPaymentMethod->token = 'live_n3xgOCEiB7T5g1FTvjd0tSRtCedT0PQDpbP1vyhVThI';
        $cardPaymentMethod->redirect_url = 'https://apimonster.ru/';
        self::assertTrue($cardPaymentMethod->save());

        $invoice = new InvoiceLog();
        $invoice->user_id = $this->userId;
        $invoice->project_id = $this->projectId;
        $invoice->customer_id = $customer->id;
        $invoice->payment_type_id = InvoiceLog::PAYMENT_TYPE_CARD;
        $invoice->payment_method_id = $cardPaymentMethod->id;
        $invoice->status_id = InvoiceLog::STATUS_ID_NEW;
        $invoice->amount = 1000;
        $invoice->purpose = 'test';
        $invoice->hash = $invoice->getHash();
        self::assertTrue($invoice->save());

        self::assertEquals(1, InvoiceLog::find()->where(['project_id' => $this->projectId, 'status_id' => InvoiceLog::STATUS_ID_NEW])->count());

        //--------

        $cases = [
            [
                'params' => [
                    'customer_id' => Customer::find()->select('id')->where(['email' => 'test1@billing.ru'])->scalar(),
                    'type_id' => Transaction::TYPE_ID_REAL,
                    'action_id' => Transaction::ACTION_ID_INCOME,
                    'payment_type_id' => Transaction::PAYMENT_TYPE_ID_CARD,
                    'external_transaction_id' => 'ABC123',
                    'comment' => 'test',
                    'invoice_id' => $invoice->id,
                    'amount' => 100.34
                ],
                'code' => 200
            ],
            [
                'params' => [
                    'customer_id' => Customer::find()->select('id')->where(['email' => 'test1@billing.ru'])->scalar(),
//                    'product_id' => Product::find()->select('id')->where(['name' => 'product_base'])->scalar(),
                    'type_id' => Transaction::TYPE_ID_REAL,
                    'action_id' => Transaction::ACTION_ID_INCOME,
                    'payment_type_id' => Transaction::PAYMENT_TYPE_ID_CARD,
                    'external_transaction_id' => 'ABC12333',
//                    'invoice_id' => $invoice->id,
                    'comment' => 'test',
                    'amount' => 100.34
                ],
                'code' => 200
            ],
            [
                'params' => [
                    'customer_id' => Customer::find()->select('id')->where(['email' => 'test1@billing.ru'])->scalar(),
//                    'product_id' => Product::find()->select('id')->where(['name' => 'product_base'])->scalar(),
                    'type_id' => Transaction::TYPE_ID_REAL,
                    'action_id' => Transaction::ACTION_ID_INCOME,
                    'payment_type_id' => Transaction::PAYMENT_TYPE_ID_CARD,
                    'external_transaction_id' => 'ABC12444',
//                    'invoice_id' => $invoice->id,
                    'comment' => 'test',
                    'amount' => 100.34
                ],
                'code' => 200
            ],
            [
                'params' => [
                    'customer_id' => Customer::find()->select('id')->where(['email' => 'test1@billing.ru'])->scalar(),
                    'type_id' => Transaction::TYPE_ID_REAL,
                    'action_id' => Transaction::ACTION_ID_INCOME,
                    'payment_type_id' => Transaction::PAYMENT_TYPE_ID_CARD,
                    'external_transaction_id' => 'ABC12555',
                    'invoice_id' => 123123,
                    'comment' => 'test',
                    'amount' => 100.34
                ],
                'code' => 400
            ],
        ];

        foreach ($cases as $case) {
            $params = $case['params'];
            $I->sendPost('/transaction/income', $params);
            $I->seeResponseCodeIs($case['code']);
            $I->seeResponseIsJson();
        }

        self::assertEquals(1, InvoiceLog::find()->where(['project_id' => $this->projectId, 'status_id' => InvoiceLog::STATUS_ID_SUCCESS])->count());
    }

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
                'free_period' => 7,
                'is_default' => 1,
            ],
            [
                'name' => 'product_phone',
                'purchase_type' => Product::PURCHASE_TYPE_SUBSCRIPTION,
                'is_auto_create_instance' => 0,
                'free_period' => 14,
                'is_default' => 0,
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
            $model->save();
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

        $testTs = time() - 86400 * 30;

        //--------

        $cases = [
            [
                'params' => [
                    'customer_id' => Customer::find()->select('id')->where(['email' => 'test1@billing.ru'])->scalar(),
                    'product_id' => Product::find()->select('id')->where(['name' => 'product_base'])->scalar(),
                    'rate_id' => null,
                    'type_id' => Transaction::TYPE_ID_REAL,
                    'action_id' => Transaction::ACTION_ID_OUTGOING,
                    'category_id' => Transaction::CATEGORY_ID_OUTGOING_TRAFFIC,
                    'payment_type_id' => Transaction::PAYMENT_TYPE_ID_CARD,
                    'external_transaction_id' => 'ABC123',
                    'comment' => 'test',
                    'amount' => 100.34
                ],
                'code' => 200
            ],
            [
                'params' => [
                    'customer_id' => Customer::find()->select('id')->where(['email' => 'test1@billing.ru'])->scalar(),
//                    'product_id' => Product::find()->select('id')->where(['name' => 'product_base'])->scalar(),
                    'type_id' => Transaction::TYPE_ID_REAL,
                    'action_id' => Transaction::ACTION_ID_INCOME,
                    'payment_type_id' => Transaction::PAYMENT_TYPE_ID_CARD,
                    'external_transaction_id' => 'ABC124',
                    'comment' => 'test',
                    'amount' => 100.34
                ],
                'code' => 200
            ],
            [
                'params' => [
                    'customer_id' => Customer::find()->select('id')->where(['email' => 'test1@billing.ru'])->scalar(),
//                    'product_id' => Product::find()->select('id')->where(['name' => 'product_base'])->scalar(),
                    'type_id' => Transaction::TYPE_ID_REAL,
                    'action_id' => Transaction::ACTION_ID_INCOME,
                    'payment_type_id' => Transaction::PAYMENT_TYPE_ID_CARD,
                    'external_transaction_id' => 'ABC1235',
                    'comment' => 'test',
                    'amount' => 777,
                    'created_at' => $testTs
                ],
                'code' => 200
            ],
            [
                'params' => [
                    'customer_id' => Customer::find()->select('id')->where(['email' => 'test1@billing.ru'])->scalar(),
                    'product_id' => Product::find()->select('id')->where(['name' => 'product_base'])->scalar(),
                    'type_id' => Transaction::TYPE_ID_REAL,
                    'action_id' => Transaction::ACTION_ID_INCOME,
                    'payment_type_id' => Transaction::PAYMENT_TYPE_ID_CARD,
                    'external_transaction_id' => 'ABC126',
                    'comment' => 'test',
                    'amount' => 100.34
                ],
                'code' => 400
            ],
            [
                'params' => [
                    'customer_id' => Customer::find()->select('id')->where(['email' => 'test1@billing.ru'])->scalar(),
                    'product_id' => Product::find()->select('id')->where(['name' => 'product_base'])->scalar(),
                    'rate_id' => Rate::find()->select('id')->where(['name' => 'product_base_t_1000'])->scalar(),
                    'type_id' => Transaction::TYPE_ID_REAL,
                    'action_id' => Transaction::ACTION_ID_OUTGOING,
                    'category_id' => Transaction::CATEGORY_ID_OUTGOING_SUBSCRIPTION,
                    'payment_type_id' => Transaction::PAYMENT_TYPE_ID_CARD,
                    'external_transaction_id' => 'ABC127',
                    'comment' => 'test',
                    'amount' => 100.34
                ],
                'code' => 200
            ],
            [
                'params' => [
                    'customer_id' => Customer::find()->select('id')->where(['email' => 'test1@billing.ru'])->scalar(),
                    'product_id' => Product::find()->select('id')->where(['name' => 'product_base'])->scalar(),
                    'type_id' => 100,
                    'action_id' => Transaction::ACTION_ID_INCOME,
                    'payment_type_id' => Transaction::PAYMENT_TYPE_ID_CARD,
                    'external_transaction_id' => 'ABC128',
                    'comment' => 'test',
                    'amount' => 100.34
                ],
                'code' => 400
            ],
            [
                'params' => [
                    'customer_id' => Customer::find()->select('id')->where(['email' => 'test1@billing.ru'])->scalar(),
                    'product_id' => Product::find()->select('id')->where(['name' => 'product_base'])->scalar(),
                    'type_id' => Transaction::TYPE_ID_REAL,
                    'action_id' => Transaction::ACTION_ID_INCOME,
                    'payment_type_id' => 234,
                    'external_transaction_id' => 'ABC129',
                    'comment' => 'test',
                    'amount' => 100.34
                ],
                'code' => 400
            ],
            [
                'params' => [
                    'customer_id' => Customer::find()->select('id')->where(['email' => 'test1@billing.ru'])->scalar(),
                    'product_id' => Product::find()->select('id')->where(['name' => 'product_base'])->scalar(),
                    'type_id' => Transaction::TYPE_ID_REAL,
                    'action_id' => 23434,
                    'payment_type_id' => Transaction::PAYMENT_TYPE_ID_CARD,
                    'external_transaction_id' => 'ABC130',
                    'comment' => 'test',
                    'amount' => 100.34
                ],
                'code' => 400
            ],
            [
                'params' => [
                    'customer_id' => Customer::find()->select('id')->where(['email' => 'test1@billing.ru'])->scalar(),
                    'type_id' => Transaction::TYPE_ID_REAL,
                    'action_id' => Transaction::ACTION_ID_INCOME,
                    'payment_type_id' => Transaction::PAYMENT_TYPE_ID_CARD,
                    'external_transaction_id' => 'ABC131',
                    'comment' => 'test',
                    'amount' => 0
                ],
                'code' => 400
            ],
            [
                'params' => [
                    'customer_id' => Customer::find()->select('id')->where(['email' => 'test1@billing.ru'])->scalar(),
                    'type_id' => Transaction::TYPE_ID_REAL,
                    'action_id' => Transaction::ACTION_ID_INCOME,
                    'payment_type_id' => Transaction::PAYMENT_TYPE_ID_CARD,
                    'external_transaction_id' => 'ABC132',
                    'comment' => 'test',
                    'amount' => 9999999999
                ],
                'code' => 400
            ],
            [
                'params' => [
                    'customer_id' => 123,
                    'type_id' => Transaction::TYPE_ID_REAL,
                    'action_id' => Transaction::ACTION_ID_INCOME,
                    'payment_type_id' => Transaction::PAYMENT_TYPE_ID_CARD,
                    'external_transaction_id' => 'ABC133',
                    'comment' => 'test',
                    'amount' => 100.34
                ],
                'code' => 400
            ],
            [
                'params' => [
                    'customer_id' => Customer::find()->select('id')->where(['email' => 'test1@billing.ru'])->scalar(),
                    'product_id' => 456,
                    'type_id' => Transaction::TYPE_ID_REAL,
                    'action_id' => Transaction::ACTION_ID_OUTGOING,
                    'payment_type_id' => Transaction::PAYMENT_TYPE_ID_CARD,
                    'category_id' => Transaction::CATEGORY_ID_OUTGOING_SUBSCRIPTION,
                    'external_transaction_id' => 'ABC134',
                    'comment' => 'test',
                    'amount' => 100.34
                ],
                'code' => 400
            ],
        ];

        foreach ($cases as $case) {
            $params = $case['params'];

            $I->sendPost('/transaction', $params);
            $I->seeResponseCodeIs($case['code']);
            $I->seeResponseIsJson();
        }

        self::assertTrue(Transaction::find()->where(['created_at' => $testTs])->exists());

        $customerId = Customer::find()->select('id')->where(['email' => 'test1@billing.ru'])->scalar();

        self::assertTrue(Transaction::find()->where(['customer_id' => $customerId])->count() > 0);

        $params = [
            'customer_id' => $customerId
        ];

        $I->sendPost('/transaction/remove-all', $params);
        $I->seeResponseCodeIs(200);
        $I->seeResponseIsJson();

        self::assertEquals(0, Transaction::find()->where(['customer_id' => $customerId])->count());

    }

    public function testWidget()
    {
        $I = $this->tester;

        Customer::deleteAll(['project_id' => $this->projectId]);
        Transaction::deleteAll(['project_id' => $this->projectId]);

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
                'free_period' => 7,
                'is_default' => 1,
            ],
            [
                'name' => 'product_phone',
                'purchase_type' => Product::PURCHASE_TYPE_SUBSCRIPTION,
                'is_auto_create_instance' => 0,
                'free_period' => 14,
                'is_default' => 0,
            ]
        ];

        $rates = [
            [
                'name' => 't_1000',
                'cost' => 1000,

            ],
            [
                'name' => 't_2000',
                'cost' => 2000,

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

        //--------

        $cases = [
            [
                'params' => [
                    'customer_id' => Customer::find()->select('id')->where(['email' => 'test1@billing.ru'])->scalar(),
//                    'product_id' => Product::find()->select('id')->where(['name' => 'product_base'])->scalar(),
                    'type_id' => Transaction::TYPE_ID_REAL,
                    'action_id' => Transaction::ACTION_ID_INCOME,
                    'payment_type_id' => Transaction::PAYMENT_TYPE_ID_CARD,
                    'external_transaction_id' => 'ABC123',
                    'comment' => 'test',
                    'amount' => 100
                ],
                'code' => 200
            ],
            [
                'params' => [
                    'customer_id' => Customer::find()->select('id')->where(['email' => 'test1@billing.ru'])->scalar(),
//                    'product_id' => Product::find()->select('id')->where(['name' => 'product_base'])->scalar(),
                    'type_id' => Transaction::TYPE_ID_REAL,
                    'action_id' => Transaction::ACTION_ID_INCOME,
                    'payment_type_id' => Transaction::PAYMENT_TYPE_ID_CARD,
                    'external_transaction_id' => 'ABC124',
                    'comment' => 'test',
                    'amount' => 110
                ],
                'code' => 200
            ],
            [
                'params' => [
                    'customer_id' => Customer::find()->select('id')->where(['email' => 'test1@billing.ru'])->scalar(),
                    'product_id' => Product::find()->select('id')->where(['name' => 'product_base'])->scalar(),
                    'rate_id' => Rate::find()->select('id')->where(['name' => 'product_base_t_1000'])->scalar(),
                    'type_id' => Transaction::TYPE_ID_REAL,
                    'action_id' => Transaction::ACTION_ID_OUTGOING,
                    'category_id' => Transaction::CATEGORY_ID_OUTGOING_SUBSCRIPTION,
                    'payment_type_id' => Transaction::PAYMENT_TYPE_ID_CARD,
                    'external_transaction_id' => 'ABC125',
                    'comment' => 'test',
                    'amount' => 120
                ],
                'code' => 200
            ],
            [
                'params' => [
                    'customer_id' => Customer::find()->select('id')->where(['email' => 'test1@billing.ru'])->scalar(),
                    'product_id' => Product::find()->select('id')->where(['name' => 'product_base'])->scalar(),
                    'rate_id' => Rate::find()->select('id')->where(['name' => 'product_base_t_1000'])->scalar(),
                    'type_id' => Transaction::TYPE_ID_REAL,
                    'action_id' => Transaction::ACTION_ID_OUTGOING,
                    'category_id' => Transaction::CATEGORY_ID_OUTGOING_SUBSCRIPTION,
                    'payment_type_id' => Transaction::PAYMENT_TYPE_ID_CARD,
                    'external_transaction_id' => 'ABC126',
                    'comment' => 'test',
                    'amount' => 130
                ],
                'code' => 200
            ],
            [
                'params' => [
                    'customer_id' => Customer::find()->select('id')->where(['email' => 'test1@billing.ru'])->scalar(),
                    'product_id' => Product::find()->select('id')->where(['name' => 'product_base'])->scalar(),
                    'rate_id' => Rate::find()->select('id')->where(['name' => 'product_base_t_1000'])->scalar(),
                    'type_id' => Transaction::TYPE_ID_REAL,
                    'action_id' => Transaction::ACTION_ID_OUTGOING,
                    'category_id' => Transaction::CATEGORY_ID_OUTGOING_TRAFFIC,
                    'payment_type_id' => Transaction::PAYMENT_TYPE_ID_CARD,
                    'external_transaction_id' => 'ABC127',
                    'comment' => 'test',
                    'amount' => 140
                ],
                'code' => 200
            ],
            [
                'params' => [
                    'customer_id' => Customer::find()->select('id')->where(['email' => 'test1@billing.ru'])->scalar(),
                    'product_id' => Product::find()->select('id')->where(['name' => 'product_base'])->scalar(),
                    'rate_id' => Rate::find()->select('id')->where(['name' => 'product_base_t_1000'])->scalar(),
                    'type_id' => Transaction::TYPE_ID_REAL,
                    'action_id' => Transaction::ACTION_ID_OUTGOING,
                    'category_id' => Transaction::CATEGORY_ID_OUTGOING_TRAFFIC,
                    'payment_type_id' => Transaction::PAYMENT_TYPE_ID_CARD,
                    'external_transaction_id' => 'ABC128',
                    'comment' => 'test',
                    'amount' => 150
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

        $params = [
            'email' => 'test1@billing.ru'
        ];

        $I->sendGet('/transaction/history-by-customer-all-categories', $params);
        $I->seeResponseCodeIs($case['code']);
        $I->seeResponseIsJson();

        $params = [
            'email' => 'test1@billing.rubla'
        ];

        $I->sendGet('/transaction/history-by-customer-all-categories', $params);
        $I->seeResponseCodeIs(400);

        $params = [
        ];

        $I->sendGet('/transaction/history-by-customer-all-categories', $params);
        $I->seeResponseCodeIs(400);

        self::assertEquals(0, Log::find()->count());
    }

}