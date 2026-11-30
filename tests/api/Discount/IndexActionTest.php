<?php

namespace api\Discount;

use app\components\common\AppCodeceptionUnit;
use app\components\helpers\HashHelper;
use app\models\Customer;
use app\models\CustomerDiscount;
use app\models\Product;
use app\models\ProductDiscount;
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
        ProductDiscount::deleteAll(['project_id' => $this->projectId]);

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

            $discounts = [
                [
                    'period' => 3,
                    'discount' => 5
                ],
                [
                    'period' => 6,
                    'discount' => 10
                ],
                [
                    'period' => 12,
                    'discount' => 25
                ]
            ];

            foreach ($discounts as $key => $discount) {
                $productDiscount = new ProductDiscount();
                $productDiscount->user_id = $this->userId;
                $productDiscount->project_id = $this->projectId;
                $productDiscount->product_id = $model->id;
                $productDiscount->is_active = 1;
                $productDiscount->period = $discount['period'];
                $productDiscount->discount = $discount['discount'];
                self::assertTrue($productDiscount->save());
            }
        }

        //--------

        $product = Product::findOne(['project_id' => $this->projectId, 'name' => 'product_base']);

        $rate = Rate::findOne(['project_id' => $this->projectId, 'name' => 'product_base_t_1000']);

//        $customerId = (int)Yii::$app->request->getBodyParam('customer_id');
//        $productId = (int)Yii::$app->request->getBodyParam('product_id');
//        $rateId = (int)Yii::$app->request->getBodyParam('rate_id');
//        $discountPercent = (int)Yii::$app->request->getBodyParam('discount_percent');
//        $discountAmount = (int)Yii::$app->request->getBodyParam('discount_amount');
//        $expiresAt = (int)Yii::$app->request->getBodyParam('expires_at');

        $cases = [
            [
                'params' => [
                    'customer_id' => $customer->id,
                    'product_id' => $product->id,
                    'rate_id' => $rate->id,
                    'discount_percent' => 5,
                    'discount_amount' => 100,
                    'expires_at' => time() + 86400,

                ],
                'code' => 200
            ],
            [
                'params' => [
                    'customer_id' => $customer->id,
                    'product_id' => $product->id,
                    'rate_id' => $rate->id,
                    'discount_percent' => '5',
                    'discount_amount' => '873.00',
                    'expires_at' => time() + 86400,

                ],
                'code' => 200
            ],
            [
                'params' => [
                    'customer_id' => $customer->id,
                    'product_id' => 0,
                    'rate_id' => $rate->id,
                    'discount_percent' => 5,
                    'discount_amount' => 100,
                    'expires_at' => time() + 86400,

                ],
                'code' => 400
            ],
            [
                'params' => [
                    'customer_id' => $customer->id,
                    'product_id' => $product->id,
                    'rate_id' => 0,
                    'discount_percent' => 5,
                    'discount_amount' => 100,
                    'expires_at' => time() + 86400,

                ],
                'code' => 400
            ],
            [
                'params' => [
                    'customer_id' => 0,
                    'product_id' => $product->id,
                    'rate_id' => $rate->id,
                    'discount_percent' => 5,
                    'discount_amount' => 100,
                    'expires_at' => time() + 86400,

                ],
                'code' => 400
            ],
            [
                'params' => [
                    'customer_id' => $customer->id,
                    'product_id' => $product->id,
                    'rate_id' => $rate->id,
                    'discount_percent' => 1000,
                    'discount_amount' => 100,
                    'expires_at' => time() + 86400,

                ],
                'code' => 400
            ],
            [
                'params' => [
                    'customer_id' => $customer->id,
                    'product_id' => $product->id,
                    'rate_id' => $rate->id,
                    'discount_percent' => 0,
                    'discount_amount' => 100,
                    'expires_at' => time() + 86400,

                ],
                'code' => 400
            ],
            [
                'params' => [
                    'customer_id' => $customer->id,
                    'product_id' => $product->id,
                    'rate_id' => $rate->id,
                    'discount_percent' => -1,
                    'discount_amount' => 100,
                    'expires_at' => time() + 86400,

                ],
                'code' => 400
            ],
            [
                'params' => [
                    'customer_id' => $customer->id,
                    'product_id' => $product->id,
                    'rate_id' => $rate->id,
                    'discount_percent' => 5,
                    'discount_amount' => 0,
                    'expires_at' => time() + 86400,
                ],
                'code' => 400
            ],
            [
                'params' => [
                    'customer_id' => $customer->id,
                    'product_id' => $product->id,
                    'rate_id' => $rate->id,
                    'discount_percent' => 5,
                    'discount_amount' => 100,
                    'expires_at' => 0,

                ],
                'code' => 400
            ],
        ];

        foreach ($cases as $case) {
            $params = $case['params'];
            $I->sendPost('/discount', $params);
            $I->seeResponseCodeIs($case['code']);
            $I->seeResponseIsJson();
        }

        self::assertEquals(2, CustomerDiscount::find()->where(['customer_id' => $customer->id])->count());

        $params = [
            'customer_id' => $customer->id,
        ];
        $I->sendPost('/discount/remove-all', $params);
        $I->seeResponseCodeIs(200);
        $I->seeResponseIsJson();

        self::assertEquals(0, CustomerDiscount::find()->where(['customer_id' => $customer->id])->count());

    }
}