<?php

namespace api\ProductInstance;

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


    public function testCreate()
    {
        $I = $this->tester;

        self::assertEquals(0, Product::find()->where(['project_id' => $this->projectId])->count());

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

        }

        $productAutoOff = Product::find()->where(['project_id' => $this->projectId, 'is_auto_create_instance' => 0])->one();
        $productAutoOn = Product::find()->where(['project_id' => $this->projectId, 'is_auto_create_instance' => 1])->one();
        $customer = Customer::find()->where(['project_id' => $this->projectId])->one();

        $cases = [
            [
                'params' => [
                    'customer_id' => $customer->id,
                    'product_id' => $productAutoOff->id,
                    'external_id' => '1',
                    'code' => '79990000001'
                ],
                'code' => 200
            ],
            [
                'params' => [
                    'customer_id' => $customer->id,
                    'product_id' => $productAutoOff->id,
                    'external_id' => '3',
                    'code' => '79990000003'
                ],
                'code' => 200
            ],
            [
                'params' => [
                    'customer_id' => $customer->id,
                    'product_id' => $productAutoOff->id,
                    'external_id' => '4',
                    'code' => '79990000003'
                ],
                'code' => 200
            ],
            [
                'params' => [
                    'customer_id' => $customer->id,
                    'product_id' => $productAutoOff->id,
                    'external_id' => '1',
                    'code' => '79990000001'
                ],
                'code' => 400
            ],
            [
                'params' => [
                    'customer_id' => $customer->id,
                    'product_id' => $productAutoOn->id,
                    'external_id' => '2',
                    'code' => '79990000002'
                ],
                'code' => 400
            ],
        ];

        foreach ($cases as $case) {
            $params = $case['params'];

            $I->sendPost('/product-instance', $params);
            $I->seeResponseCodeIs($case['code']);
            $I->seeResponseIsJson();
        }

        self::assertEquals(3, ProductInstance::find()->where(['project_id' => $this->projectId, 'is_auto_created' => 0])->count());

    }

    public function testDelete()
    {
        $I = $this->tester;

        self::assertEquals(0, Product::find()->where(['project_id' => $this->projectId])->count());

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

        }

        $customer = Customer::find()->where(['project_id' => $this->projectId])->one();
        $productAutoOff = Product::find()->where(['project_id' => $this->projectId, 'is_auto_create_instance' => 0])->one();

        $cases = [
            [
                'params' => [
                    'customer_id' => $customer->id,
                    'product_id' => $productAutoOff->id,
                    'external_id' => '1',
                    'code' => '79990000001'
                ],
                'code' => 200
            ],
        ];

        foreach ($cases as $case) {
            $params = $case['params'];

            $I->sendPost('/product-instance', $params);
            $I->seeResponseCodeIs($case['code']);
            $I->seeResponseIsJson();
        }


        $productInstance = ProductInstance::find()->where(['project_id' => $this->projectId])->one();

        self::assertTrue($productInstance->id > 0);

        $cases = [
            [
                'params' => [
                    'id' => 1,
                    'product_id' => $productInstance->product_id,
                    'customer_id' => $customer->id,
                ],
                'code' => 400
            ],
            [
                'params' => [
                    'id' => $productInstance->id,
                    'product_id' => 1,
                    'customer_id' => $customer->id,
                ],
                'code' => 400
            ],
            [
                'params' => [
                    'id' => $productInstance->id,
                    'product_id' => $productInstance->product_id,
                    'customer_id' => 1,
                ],
                'code' => 400
            ],
            [
                'params' => [
                    'id' => $productInstance->id,
                    'product_id' => $productInstance->product_id,
                    'customer_id' => $customer->id,
                ],
                'code' => 200
            ],
            [
                'params' => [
                    'id' => $productInstance->id,
                    'product_id' => $productInstance->product_id,
                    'customer_id' => $customer->id,
                ],
                'code' => 400
            ]
        ];

        foreach ($cases as $case) {
            $params = $case['params'];

            $I->sendDelete('/product-instance', $params);
            $I->seeResponseCodeIs($case['code']);
            $I->seeResponseIsJson();
        }

    }
}