<?php

namespace api\Product;

use app\components\ArrayHelper;
use app\components\common\AppCodeceptionUnit;
use app\components\helpers\HashHelper;
use app\components\helpers\JsonHelper;
use app\models\Customer;
use app\models\Product;
use app\models\Rate;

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

        self::assertEquals(0, Product::find()->where(['project_id' => $this->projectId])->count());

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
                'code' => 200,
                'balance' => null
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

        $customer = Customer::findOne(['email' => 'test1@billing.ru']);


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
        }

        $params = [];
        $I->sendGet('/product/get-default-product', $params);
        $I->seeResponseCodeIs(200);

        Product::updateAll(['is_default' => 0], ['project_id' => $this->projectId]);

        $params = [];
        $I->sendGet('/product/get-default-product', $params);
        $I->seeResponseCodeIs(400);
    }
}