<?php

namespace api\EmailEvent;

use app\components\common\AppCodeceptionUnit;
use app\components\helpers\HashHelper;
use app\models\Customer;
use app\models\CustomerDiscount;
use app\models\EmailEvent;
use app\models\EmailEventUnfollowed;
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
        EmailEvent::deleteAll(['project_id' => $this->projectId]);

        self::assertEquals(0, Customer::find()->where(['project_id' => $this->projectId])->count());
        self::assertEquals(0, EmailEvent::find()->where(['project_id' => $this->projectId])->count());

        $event = new EmailEvent();
        $event->user_id = $this->userId;
        $event->project_id = $this->projectId;
        $event->event_id = EmailEvent::EVENT_REGISTER;
        $event->is_active = 1;
        $event->title = 'test';
        $event->name = 'test';
        $event->body = 'test';
        $event->day = 20;
        $event->hour = 20;
        $event->webhook_url = 'http://test.com';
        $event->limit = 20;
        $event->save();
        self::assertTrue($event->save());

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

        $customer = Customer::findOne(['project_id' => $this->projectId, 'email' => 'test1@billing.ru']);

        $cases = [
            [
                'params' => [
                    'customer_hash' => $customer->hash,
                    'event_id' => $event->id,
                ],
                'code' => 200
            ],
            [
                'params' => [
                    'customer_hash' => 'bla',
                    'event_id' => $event->id,
                ],
                'code' => 400
            ],
            [
                'params' => [
                    'customer_hash' => $customer->hash,
                    'event_id' => 1212,
                ],
                'code' => 400
            ]
        ];

        foreach ($cases as $case) {
            $params = $case['params'];
            $I->sendGet('/email-event/unfollow', $params);
            $I->seeResponseCodeIs($case['code']);
            $I->seeResponseIsJson();
        }


        self::assertTrue(EmailEventUnfollowed::find()->where(['project_id' => $this->projectId, 'event_id' => $event->id, 'customer_id' => $customer->id])->exists());
    }
}