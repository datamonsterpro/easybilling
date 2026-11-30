<?php

namespace api\CardPaymentMethod;

use app\components\common\AppCodeceptionUnit;
use app\components\helpers\HashHelper;
use app\models\CardPaymentMethod;
use app\models\Customer;
use app\models\InvoiceLog;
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

        Customer::deleteAll(['project_id' => $this->projectId]);
        InvoiceLog::deleteAll(['project_id' => $this->projectId]);
        CardPaymentMethod::deleteAll(['project_id' => $this->projectId]);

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

        $cardPaymentMethod = new CardPaymentMethod();
        $cardPaymentMethod->user_id = $this->userId;
        $cardPaymentMethod->project_id = $this->projectId;
        $cardPaymentMethod->is_active = 1;
        $cardPaymentMethod->name = 'Yoomoney';
        $cardPaymentMethod->service_id = CardPaymentMethod::SERVICE_YOOKASSA;
        $cardPaymentMethod->currency = 'RUB';
        $cardPaymentMethod->shop_id = '827796';
        $cardPaymentMethod->token = 'live_n3xgOCEiB7T5g1FTvjd0tSRtCedT0PQDpbP1vyhVThI';
        $cardPaymentMethod->redirect_url = 'https://apimonster.ru/';
        self::assertTrue($cardPaymentMethod->save());

        //--------

        $cases = [
            [
                'params' => [
                    'email' => Customer::find()->select('email')->where(['email' => 'test1@billing.ru'])->scalar(),
                    'payment_method_id' => $cardPaymentMethod->id,
                    'amount' => 1000,
                    'purpose' => 'test',
                    'save_payment_method' => 0

                ],
                'code' => 200
            ],
            [
                'params' => [
                    'email' => Customer::find()->select('email')->where(['email' => 'test1@billing.ru'])->scalar(),
                    'payment_method_id' => $cardPaymentMethod->id,
                    'amount' => 1000,
                    'purpose' => 'test',
                    'save_payment_method' => 1
                ],
                'code' => 200
            ],
            [
                'params' => [
                    'email' => Customer::find()->select('email')->where(['email' => 'test1@billing.ru'])->scalar(),
                    'payment_method_id' => 10000,
                    'amount' => 1000,
                    'purpose' => 'test',
                    'save_payment_method' => 0

                ],
                'code' => 400
            ],
            [
                'params' => [
                    'email' => 'test@bla.com',
                    'payment_method_id' => 1,
                    'amount' => 1000,
                    'purpose' => 'test',
                    'save_payment_method' => 0

                ],
                'code' => 400
            ],
        ];

        foreach ($cases as $case) {
            $params = $case['params'];
            $I->sendPost('/card-payment-method/get-payment-url', $params);
            $I->seeResponseCodeIs($case['code']);
            $I->seeResponseIsJson();
        }

        self::assertEquals(2, InvoiceLog::find()->where(['project_id' => $this->projectId])->count());

        $I->sendGet('/card-payment-method', $params);
        $I->seeResponseCodeIs(200);
        $I->seeResponseIsJson();
        $I->seeResponseContains('Yoomoney');
    }
}