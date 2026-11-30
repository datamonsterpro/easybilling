<?php

namespace api\ClosingDoc;

use app\components\ArrayHelper;
use app\components\common\AppCodeceptionUnit;
use app\components\helpers\HashHelper;
use app\components\helpers\JsonHelper;
use app\models\ClosingDoc;
use app\models\Customer;
use app\models\Product;
use app\models\Rate;
use app\models\TgstatPost;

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

        ClosingDoc::deleteAll(['project_id' => $this->projectId]);
        Customer::deleteAll(['project_id' => $this->projectId]);

        self::assertEquals(0, ClosingDoc::find()->where(['project_id' => $this->projectId])->count());

        $params = [
            'email' => 'test1@billing.ru',
            'phone' => '7999000001',
            'external_id' => 123456
        ];
        $I->sendPost('/customer', $params);
        $I->seeResponseCodeIs(200);
        $I->seeResponseIsJson();

        $customer = Customer::findOne(['project_id' => $this->projectId]);


        $cases = [
            [
                'params' => [
                ],
                'code' => 400
            ],
            [
                'params' => [
                    'customer_id' => $customer->id,
                    'type_id' => ClosingDoc::TYPE_ID_CERTIFICATE_OF_COMPLETION_OF_WORK,
                    'url' => 'https://example.com/',
                    'date_at' => '2026-05-01'
                ],
                'code' => 200
            ],
            [
                'params' => [
                    'customer_id' => $customer->id,
                    'type_id' => ClosingDoc::TYPE_ID_CERTIFICATE_OF_COMPLETION_OF_WORK,
                    'url' => 'https://example.com/',
                    'date_at' => '1675112400'
                ],
                'code' => 200
            ],
            [
                'params' => [
                    'customer_id' => $customer->id,
                    'type_id' => ClosingDoc::TYPE_ID_CERTIFICATE_OF_COMPLETION_OF_WORK,
                    'url' => 'https://example.com/',
                    'date_at' => '2026-06-01'
                ],
                'code' => 200
            ],
            [
                'params' => [
                    'customer_id' => $customer->id,
                    'type_id' => ClosingDoc::TYPE_ID_CERTIFICATE_OF_COMPLETION_OF_WORK,
                    'url' => 'https://example.com/',
                    'date_at' => '2026-06-01'
                ],
                'code' => 400
            ],
            [
                'params' => [
                    'customer_id' => $customer->id,
                    'type_id' => ClosingDoc::TYPE_ID_CERTIFICATE_OF_COMPLETION_OF_WORK,
                    'url' => 'example.com',
                    'date_at' => '2026-07-01'
                ],
                'code' => 400
            ],
            [
                'params' => [
                    'customer_id' => $customer->id,
                    'type_id' => 10,
                    'url' => 'https://example.com/',
                    'date_at' => '2026-07-01'
                ],
                'code' => 400
            ],
            [
                'params' => [
                    'customer_id' => $customer->id,
                    'type_id' => ClosingDoc::TYPE_ID_CHECK,
                    'url' => 'https://example.com/1',
                    'date_at' => '2026-07-01'
                ],
                'code' => 200
            ],
            [
                'params' => [
                    'customer_id' => $customer->id,
                    'type_id' => ClosingDoc::TYPE_ID_CHECK,
                    'url' => 'https://example.com/2',
                    'date_at' => '2026-07-01'
                ],
                'code' => 200
            ],
            [
                'params' => [
                    'customer_id' => '123456',
                    'type_id' => ClosingDoc::TYPE_ID_CHECK,
                    'url' => 'https://example.com/3',
                    'date_at' => '2026-07-01'
                ],
                'code' => 200
            ],
        ];

        foreach ($cases as $case) {
            $params = $case['params'];


            $I->sendPost('/closing-doc', $params);
            $I->seeResponseCodeIs($case['code']);
            $I->seeResponseIsJson();
        }

        $params = [
            'customer_id' => $customer->id,
        ];
        $I->sendGet('/closing-doc', $params);
        $I->seeResponseCodeIs(200);
        $I->seeResponseContains('example.com');

        $params = [
            'email' => $customer->email,
        ];
        $I->sendGet('/closing-doc', $params);
        $I->seeResponseCodeIs(200);
        $I->seeResponseContains('example.com');

        $params = [
            'email' => 'bla',
        ];
        $I->sendGet('/closing-doc', $params);
        $I->seeResponseCodeIs(400);

        self::assertEquals(6, ClosingDoc::find()->where(['project_id' => $this->projectId])->count());

        self::assertEquals(6, ClosingDoc::find()->where(['customer_id' => $customer->id])->count());

        $params = [
            'customer_id' => $customer->id
        ];
        $I->sendPost('/closing-doc/remove-all', $params);
        $I->seeResponseCodeIs(200);

        self::assertEquals(0, ClosingDoc::find()->where(['customer_id' => $customer->id])->count());
    }

}