<?php

namespace api\Rate;

use app\components\ArrayHelper;
use app\components\common\AppCodeceptionUnit;
use app\components\helpers\HashHelper;
use app\components\helpers\JsonHelper;
use app\models\Click;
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

        self::assertEquals(0, Click::find()->where(['project_id' => $this->projectId])->count());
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

        $customerId = Customer::findOne(['email' => 'test1@billing.ru', 'project_id' => $this->projectId])->id;

        $cases = [
            [
                'params' => [
                    'customer_id' => $customerId,
                    'url' => 'https://app.easybilling.pro/',
                ],
                'code' => 200,
            ],
            [
                'params' => [
                    'customer_id' => $customerId,
                    'url' => 'https://app.easybilling.pro/customer/update?id=221164',
                ],
                'code' => 200,
            ],
            [
                'params' => [
                    'customer_id' => $customerId,
                    'url' => 'https://app.easybilling.pro/api/customer/update?id=221164',
                ],
                'code' => 200,
            ],
            [
                'params' => [
                    'customer_id' => null,
                    'url' => 'https://app.easybilling.pro/api/customer/update?id=221164',
                ],
                'code' => 400,
            ],
            [
                'params' => [
                    'customer_id' => 123,
                    'url' => 'https://app.easybilling.pro/api/customer/update?id=221164',
                ],
                'code' => 400,
            ],
            [
                'params' => [
                    'customer_id' => $customerId,
                    'url' => '',
                ],
                'code' => 400,
            ],
            [
                'params' => [
                    'customer_id' => '',
                    'url' => '',
                ],
                'code' => 400,
            ],
        ];

        foreach ($cases as $case) {
            $params = $case['params'];

            $I->sendPost('/click/send', $params);
            $I->seeResponseCodeIs($case['code']);
            $I->seeResponseIsJson();
        }

        self::assertEquals(3, Click::find()->where(['project_id' => $this->projectId])->count());

    }
}