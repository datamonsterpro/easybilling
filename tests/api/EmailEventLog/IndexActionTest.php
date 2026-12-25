<?php

namespace api\EmailEventLog;

use app\components\common\AppCodeceptionUnit;
use app\components\helpers\ConsoleHelper;
use app\components\helpers\HashHelper;
use app\models\Customer;
use app\models\EmailEvent;
use app\models\EmailEventLog;
use app\models\EmailEventUnfollowed;
use app\models\EventQueue;
use app\models\Log;
use app\models\Product;
use app\models\Rate;
use app\models\Transaction;
use app\models\WebhookLog;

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


    public function testCustomersId()
    {
        $I = $this->tester;

        Customer::deleteAll(['project_id' => $this->projectId]);
        EmailEvent::deleteAll(['project_id' => $this->projectId]);

        self::assertEquals(0, Customer::find()->where(['project_id' => $this->projectId])->count());
        self::assertEquals(0, EmailEvent::find()->where(['project_id' => $this->projectId])->count());
        self::assertEquals(0, EmailEventLog::find()->where(['project_id' => $this->projectId])->count());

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

        $customer = Customer::findOne(['project_id' => $this->projectId, 'email' => 'test2@billing.ru']);

        $emailEvent = new EmailEvent();
        $emailEvent->user_id = $this->userId;
        $emailEvent->project_id = $this->projectId;
        $emailEvent->name = 'Тест реги';
        $emailEvent->is_active = 1;
        $emailEvent->event_id = EmailEvent::EVENT_REGISTER;
        $emailEvent->title = 'Заголовок';
        $emailEvent->body = 'Тело';
        $emailEvent->webhook_url = 'https://api.apimonster.ru/webhooks/6/2/18/f3d92686721cac1c241b820fc6421221/';
        $emailEvent->day = date('j');
        $emailEvent->hour = date('H');
        $emailEvent->limit = 0;

        self::assertTrue($emailEvent->save());

        ConsoleHelper::yiiCommand('email-event/process-event');
        ConsoleHelper::yiiCommand('email-event/process-event');

        self::assertEquals(2, EmailEventLog::find()->where(['project_id' => $this->projectId, 'status_id' => EmailEventLog::STATUS_ID_NEW])->count());

        ConsoleHelper::yiiCommand('email-event/process-log');
        ConsoleHelper::yiiCommand('email-event/process-log');

        self::assertEquals(2, Customer::find()->where(['project_id' => $this->projectId])->count());
        self::assertEquals(2, EmailEventLog::find()->where(['project_id' => $this->projectId, 'status_id' => EmailEventLog::STATUS_ID_SUCCESS])->count());

    }

    public function testBalanceIsOver()
    {
        $I = $this->tester;

        EmailEventLog::deleteAll(['project_id' => $this->projectId]);
        EmailEvent::deleteAll(['project_id' => $this->projectId]);

        self::assertEquals(0, EventQueue::find()->where(['project_id' => $this->projectId])->count());
        self::assertEquals(0, EmailEventLog::find()->where(['project_id' => $this->projectId])->count());
        self::assertEquals(0, EmailEvent::find()->where(['project_id' => $this->projectId])->count());

        $emailEvent = new EmailEvent();
        $emailEvent->user_id = $this->userId;
        $emailEvent->project_id = $this->projectId;
        $emailEvent->name = 'Тест реги';
        $emailEvent->is_active = 1;
        $emailEvent->event_id = EmailEvent::EVENT_BALANCE_IS_OVER;
        $emailEvent->title = 'Заголовок';
        $emailEvent->body = 'Тело';
        $emailEvent->webhook_url = 'https://api.apimonster.ru/webhooks/6/2/18/f3d92686721cac1c241b820fc6421221/';
        $emailEvent->day = date('j');
        $emailEvent->hour = date('H');
        $emailEvent->limit = 0;

        self::assertTrue($emailEvent->save());

        $cases = [
            [
                'params' => [
                    'email' => 'test1@billing.ru',
                    'phone' => '7999000001',
                ],
                'code' => 200,
                'transactions' => [
                    [
                        'action_id' => Transaction::ACTION_ID_INCOME,
                        'amount' => 900,
                    ],
                ],
                'balance' => 900
            ],
            [
                'params' => [
                    'email' => 'test1@billing.ru',
                    'phone' => '7999000001',
                ],
                'code' => 200,
                'transactions' => [
                    [
                        'action_id' => Transaction::ACTION_ID_INCOME,
                        'amount' => 100,
                    ],
                ],
                'balance' => 1000
            ],
            [
                'params' => [
                    'email' => 'test1@billing.ru',
                    'phone' => '7999000001',
                ],
                'code' => 200,
                'transactions' => [
                    [
                        'action_id' => Transaction::ACTION_ID_OUTGOING,
                        'category_id' => Transaction::CATEGORY_ID_OUTGOING_SUBSCRIPTION,
                        'amount' => 400,
                    ],
                ],
                'balance' => 600
            ],
            [
                'params' => [
                    'email' => 'test1@billing.ru',
                    'phone' => '7999000001',
                ],
                'code' => 200,
                'transactions' => [
                    [
                        'action_id' => Transaction::ACTION_ID_OUTGOING,
                        'category_id' => Transaction::CATEGORY_ID_OUTGOING_SUBSCRIPTION,
                        'amount' => 500,
                    ],
                ],
                'balance' => 100
            ],
            [
                'params' => [
                    'email' => 'test1@billing.ru',
                    'phone' => '7999000001',
                ],
                'code' => 200,
                'transactions' => [
                    [
                        'action_id' => Transaction::ACTION_ID_OUTGOING,
                        'category_id' => Transaction::CATEGORY_ID_OUTGOING_SUBSCRIPTION,
                        'amount' => 500,
                    ],
                ],
                'balance' => -400
            ],
            [
                'params' => [
                    'email' => 'test1@billing.ru',
                    'phone' => '7999000001',
                ],
                'code' => 200,
                'transactions' => [
                    [
                        'action_id' => Transaction::ACTION_ID_OUTGOING,
                        'category_id' => Transaction::CATEGORY_ID_OUTGOING_SUBSCRIPTION,
                        'amount' => 100,
                    ],
                ],
                'balance' => -500
            ],
        ];

        foreach ($cases as $case) {
            $params = $case['params'];

            $I->sendPost('/customer', $params);
            $I->seeResponseCodeIs($case['code']);
            $I->seeResponseIsJson();

            $customer = Customer::findOne(['email' => $case['params']['email']]);

            foreach ($case['transactions'] as $transaction) {
                $id = null;
                switch ($transaction['action_id']) {
                    case Transaction::ACTION_ID_INCOME:
                        $id = Transaction::addIncome($customer->id, Transaction::TYPE_ID_REAL, Transaction::PAYMENT_TYPE_ID_SYSTEM, null, $transaction['amount']);
                        break;
                    case Transaction::ACTION_ID_OUTGOING:
                        $id = Transaction::addOutgoing(
                            $customer->id,
                            null,
                            null,
                            Transaction::TYPE_ID_REAL,
                            Transaction::CATEGORY_ID_OUTGOING_SUBSCRIPTION,
                            HashHelper::getUuid4Hash(),
                            $transaction['amount'],
                            null
                        );
                        break;
                }
                self::assertTrue(is_numeric($id));
            }
            ConsoleHelper::yiiCommand('processing/calc-balance');
            ConsoleHelper::yiiCommand('processing/calc-balance');

            $customer = Customer::findOne(['email' => $case['params']['email']]);
            self::assertEquals($case['balance'], $customer->balance);

        }

        self::assertEquals(1, EventQueue::find()->where(['project_id' => $this->projectId, 'event_id' => EventQueue::EVENT_BALANCE_IS_OVER, 'status_id' => EventQueue::STATUS_ID_NEW])->count());

        self::assertEquals(0, Log::find()->count());

        ConsoleHelper::yiiCommand('email-event/process-event');
        ConsoleHelper::yiiCommand('email-event/process-event');

        self::assertEquals(1, EmailEventLog::find()->where(['project_id' => $this->projectId, 'status_id' => EmailEventLog::STATUS_ID_NEW])->count());

        ConsoleHelper::yiiCommand('email-event/process-log');
        ConsoleHelper::yiiCommand('email-event/process-log');

        self::assertEquals(1, Customer::find()->where(['project_id' => $this->projectId])->count());
        self::assertEquals(1, EmailEventLog::find()->where(['project_id' => $this->projectId, 'status_id' => EmailEventLog::STATUS_ID_SUCCESS])->count());
        self::assertEquals(1, EventQueue::find()->where(['project_id' => $this->projectId, 'event_id' => EventQueue::EVENT_BALANCE_IS_OVER, 'status_id' => EventQueue::STATUS_ID_SUCCESS])->count());


    }

    public function testUnfollow()
    {
        $I = $this->tester;

        EmailEventLog::deleteAll(['project_id' => $this->projectId]);
        EmailEvent::deleteAll(['project_id' => $this->projectId]);
        WebhookLog::deleteAll(['project_id' => $this->projectId]);

        self::assertEquals(0, EventQueue::find()->where(['project_id' => $this->projectId])->count());
        self::assertEquals(0, EmailEventLog::find()->where(['project_id' => $this->projectId])->count());
        self::assertEquals(0, EmailEvent::find()->where(['project_id' => $this->projectId])->count());
        self::assertEquals(0, WebhookLog::find()->where(['project_id' => $this->projectId])->count());

        $emailEvent = new EmailEvent();
        $emailEvent->user_id = $this->userId;
        $emailEvent->project_id = $this->projectId;
        $emailEvent->name = 'Тест баланса';
        $emailEvent->is_active = 1;
        $emailEvent->event_id = EmailEvent::EVENT_BALANCE_IS_OVER;
        $emailEvent->title = 'Заголовок';
        $emailEvent->body = 'Тело';
        $emailEvent->webhook_url = 'https://api.apimonster.ru/webhooks/6/2/18/f3d92686721cac1c241b820fc6421221/';
        $emailEvent->day = date('j');
        $emailEvent->hour = date('H');
        $emailEvent->limit = 0;

        self::assertTrue($emailEvent->save());

        $cases = [
            [
                'params' => [
                    'email' => 'test1@billing.ru',
                    'phone' => '7999000001',
                ],
                'code' => 200,
                'transactions' => [
                    [
                        'action_id' => Transaction::ACTION_ID_INCOME,
                        'amount' => 900,
                    ],
                ],
                'balance' => 900
            ],
            [
                'params' => [
                    'email' => 'test1@billing.ru',
                    'phone' => '7999000001',
                ],
                'code' => 200,
                'transactions' => [
                    [
                        'action_id' => Transaction::ACTION_ID_INCOME,
                        'amount' => 100,
                    ],
                ],
                'balance' => 1000
            ],
            [
                'params' => [
                    'email' => 'test1@billing.ru',
                    'phone' => '7999000001',
                ],
                'code' => 200,
                'transactions' => [
                    [
                        'action_id' => Transaction::ACTION_ID_OUTGOING,
                        'category_id' => Transaction::CATEGORY_ID_OUTGOING_SUBSCRIPTION,
                        'amount' => 400,
                    ],
                ],
                'balance' => 600
            ],
            [
                'params' => [
                    'email' => 'test1@billing.ru',
                    'phone' => '7999000001',
                ],
                'code' => 200,
                'transactions' => [
                    [
                        'action_id' => Transaction::ACTION_ID_OUTGOING,
                        'category_id' => Transaction::CATEGORY_ID_OUTGOING_SUBSCRIPTION,
                        'amount' => 500,
                    ],
                ],
                'balance' => 100
            ],
            [
                'params' => [
                    'email' => 'test1@billing.ru',
                    'phone' => '7999000001',
                ],
                'code' => 200,
                'transactions' => [
                    [
                        'action_id' => Transaction::ACTION_ID_OUTGOING,
                        'category_id' => Transaction::CATEGORY_ID_OUTGOING_SUBSCRIPTION,
                        'amount' => 500,
                    ],
                ],
                'balance' => -400
            ],
            [
                'params' => [
                    'email' => 'test1@billing.ru',
                    'phone' => '7999000001',
                ],
                'code' => 200,
                'transactions' => [
                    [
                        'action_id' => Transaction::ACTION_ID_OUTGOING,
                        'category_id' => Transaction::CATEGORY_ID_OUTGOING_SUBSCRIPTION,
                        'amount' => 100,
                    ],
                ],
                'balance' => -500
            ],
        ];

        foreach ($cases as $case) {
            $params = $case['params'];

            $I->sendPost('/customer', $params);
            $I->seeResponseCodeIs($case['code']);
            $I->seeResponseIsJson();

            $customer = Customer::findOne(['email' => $case['params']['email']]);

            foreach ($case['transactions'] as $transaction) {
                $id = null;
                switch ($transaction['action_id']) {
                    case Transaction::ACTION_ID_INCOME:
                        $id = Transaction::addIncome($customer->id, Transaction::TYPE_ID_REAL, Transaction::PAYMENT_TYPE_ID_SYSTEM, null, $transaction['amount']);
                        break;
                    case Transaction::ACTION_ID_OUTGOING:
                        $id = Transaction::addOutgoing(
                            $customer->id,
                            null,
                            null,
                            Transaction::TYPE_ID_REAL,
                            Transaction::CATEGORY_ID_OUTGOING_SUBSCRIPTION,
                            HashHelper::getUuid4Hash(),
                            $transaction['amount'],
                            null
                        );
                        break;
                }
                self::assertTrue(is_numeric($id));
            }
            ConsoleHelper::yiiCommand('processing/calc-balance');
            ConsoleHelper::yiiCommand('processing/calc-balance');

            $customer = Customer::findOne(['email' => $case['params']['email']]);
            self::assertEquals($case['balance'], $customer->balance);

        }

        $customer = Customer::findOne(['project_id' => $this->projectId, 'email' => 'test1@billing.ru']);
        $model = new EmailEventUnfollowed();
        $model->user_id = $this->userId;
        $model->project_id = $this->projectId;
        $model->customer_id = $customer->id;
        $model->event_id = $emailEvent->id;
        self::assertTrue($model->save());

        self::assertEquals(1, EventQueue::find()->where(['project_id' => $this->projectId, 'event_id' => EventQueue::EVENT_BALANCE_IS_OVER, 'status_id' => EventQueue::STATUS_ID_NEW])->count());

        self::assertEquals(0, Log::find()->count());

        ConsoleHelper::yiiCommand('email-event/process-event');
        ConsoleHelper::yiiCommand('email-event/process-event');

        self::assertEquals(1, EmailEventLog::find()->where(['project_id' => $this->projectId, 'status_id' => EmailEventLog::STATUS_ID_UNFOLLOWED])->count());

        ConsoleHelper::yiiCommand('email-event/process-log');
        ConsoleHelper::yiiCommand('email-event/process-log');

        self::assertEquals(1, EventQueue::find()->where(['project_id' => $this->projectId, 'event_id' => EventQueue::EVENT_BALANCE_IS_OVER, 'status_id' => EventQueue::STATUS_ID_SUCCESS])->count());
        self::assertEquals(0, WebhookLog::find()->where(['project_id' => $this->projectId])->count());

    }

    public function testBalanceReplenished()
    {
        $I = $this->tester;

        EmailEventLog::deleteAll(['project_id' => $this->projectId]);
        EmailEvent::deleteAll(['project_id' => $this->projectId]);

        self::assertEquals(0, EventQueue::find()->where(['project_id' => $this->projectId])->count());
        self::assertEquals(0, EmailEventLog::find()->where(['project_id' => $this->projectId])->count());
        self::assertEquals(0, EmailEvent::find()->where(['project_id' => $this->projectId])->count());

        $emailEvent = new EmailEvent();
        $emailEvent->user_id = $this->userId;
        $emailEvent->project_id = $this->projectId;
        $emailEvent->name = 'Тест реги';
        $emailEvent->is_active = 1;
        $emailEvent->event_id = EmailEvent::EVENT_BALANCE_REPLENISHED;
        $emailEvent->title = 'Заголовок';
        $emailEvent->body = 'Тело';
        $emailEvent->webhook_url = 'https://api.apimonster.ru/webhooks/6/2/18/f3d92686721cac1c241b820fc6421221/';
        $emailEvent->day = date('j');
        $emailEvent->hour = date('H');
        $emailEvent->limit = 0;

        self::assertTrue($emailEvent->save());

        $cases = [
            [
                'params' => [
                    'email' => 'test1@billing.ru',
                    'phone' => '7999000001',
                ],
                'code' => 200,
                'transactions' => [
                    [
                        'action_id' => Transaction::ACTION_ID_INCOME,
                        'amount' => 900,
                    ],
                ],
                'balance' => 900
            ],
            [
                'params' => [
                    'email' => 'test1@billing.ru',
                    'phone' => '7999000001',
                ],
                'code' => 200,
                'transactions' => [
                    [
                        'action_id' => Transaction::ACTION_ID_INCOME,
                        'amount' => 100,
                    ],
                ],
                'balance' => 1000
            ],
            [
                'params' => [
                    'email' => 'test1@billing.ru',
                    'phone' => '7999000001',
                ],
                'code' => 200,
                'transactions' => [
                    [
                        'action_id' => Transaction::ACTION_ID_OUTGOING,
                        'category_id' => Transaction::CATEGORY_ID_OUTGOING_SUBSCRIPTION,
                        'amount' => 400,
                    ],
                ],
                'balance' => 600
            ],
            [
                'params' => [
                    'email' => 'test1@billing.ru',
                    'phone' => '7999000001',
                ],
                'code' => 200,
                'transactions' => [
                    [
                        'action_id' => Transaction::ACTION_ID_OUTGOING,
                        'category_id' => Transaction::CATEGORY_ID_OUTGOING_SUBSCRIPTION,
                        'amount' => 500,
                    ],
                ],
                'balance' => 100
            ],
            [
                'params' => [
                    'email' => 'test1@billing.ru',
                    'phone' => '7999000001',
                ],
                'code' => 200,
                'transactions' => [
                    [
                        'action_id' => Transaction::ACTION_ID_OUTGOING,
                        'category_id' => Transaction::CATEGORY_ID_OUTGOING_SUBSCRIPTION,
                        'amount' => 500,
                    ],
                ],
                'balance' => -400
            ],
            [
                'params' => [
                    'email' => 'test1@billing.ru',
                    'phone' => '7999000001',
                ],
                'code' => 200,
                'transactions' => [
                    [
                        'action_id' => Transaction::ACTION_ID_OUTGOING,
                        'category_id' => Transaction::CATEGORY_ID_OUTGOING_SUBSCRIPTION,
                        'amount' => 100,
                    ],
                ],
                'balance' => -500
            ],
        ];

        foreach ($cases as $case) {
            $params = $case['params'];

            $I->sendPost('/customer', $params);
            $I->seeResponseCodeIs($case['code']);
            $I->seeResponseIsJson();

            $customer = Customer::findOne(['email' => $case['params']['email']]);

            foreach ($case['transactions'] as $transaction) {
                $id = null;
                switch ($transaction['action_id']) {
                    case Transaction::ACTION_ID_INCOME:
                        $id = Transaction::addIncome($customer->id, Transaction::TYPE_ID_REAL, Transaction::PAYMENT_TYPE_ID_SYSTEM, null, $transaction['amount']);
                        break;
                    case Transaction::ACTION_ID_OUTGOING:
                        $id = Transaction::addOutgoing(
                            $customer->id,
                            null,
                            null,
                            Transaction::TYPE_ID_REAL,
                            Transaction::CATEGORY_ID_OUTGOING_SUBSCRIPTION,
                            HashHelper::getUuid4Hash(),
                            $transaction['amount'],
                            null
                        );
                        break;
                }
                self::assertTrue(is_numeric($id));
            }
            ConsoleHelper::yiiCommand('processing/calc-balance');
            ConsoleHelper::yiiCommand('processing/calc-balance');

            $customer = Customer::findOne(['email' => $case['params']['email']]);
            self::assertEquals($case['balance'], $customer->balance);

        }

        self::assertEquals(2, EventQueue::find()->where(['project_id' => $this->projectId, 'event_id' => EventQueue::EVENT_BALANCE_REPLENISHED, 'status_id' => EventQueue::STATUS_ID_NEW])->count());

        self::assertEquals(0, Log::find()->count());

        ConsoleHelper::yiiCommand('email-event/process-event');
        ConsoleHelper::yiiCommand('email-event/process-event');

        self::assertEquals(1, EmailEventLog::find()->where(['project_id' => $this->projectId, 'status_id' => EmailEventLog::STATUS_ID_NEW])->count());

        ConsoleHelper::yiiCommand('email-event/process-log');
        ConsoleHelper::yiiCommand('email-event/process-log');

        self::assertEquals(1, Customer::find()->where(['project_id' => $this->projectId])->count());
        self::assertEquals(1, EmailEventLog::find()->where(['project_id' => $this->projectId, 'status_id' => EmailEventLog::STATUS_ID_SUCCESS])->count());
        self::assertEquals(1, EventQueue::find()->where(['project_id' => $this->projectId, 'event_id' => EventQueue::EVENT_BALANCE_REPLENISHED, 'status_id' => EventQueue::STATUS_ID_SUCCESS])->count());
        self::assertEquals(1, EventQueue::find()->where(['project_id' => $this->projectId, 'event_id' => EventQueue::EVENT_BALANCE_REPLENISHED, 'status_id' => EventQueue::STATUS_ID_IS_SKIPPED])->count());


    }

    public function testRegister()
    {
        $I = $this->tester;

        Customer::deleteAll(['project_id' => $this->projectId]);
        EmailEvent::deleteAll(['project_id' => $this->projectId]);
        WebhookLog::deleteAll(['project_id' => $this->projectId]);

        self::assertEquals(0, Customer::find()->where(['project_id' => $this->projectId])->count());
        self::assertEquals(0, EmailEvent::find()->where(['project_id' => $this->projectId])->count());
        self::assertEquals(0, EmailEventLog::find()->where(['project_id' => $this->projectId])->count());
        self::assertEquals(0, WebhookLog::find()->where(['project_id' => $this->projectId])->count());

        $emailEvent = new EmailEvent();
        $emailEvent->user_id = $this->userId;
        $emailEvent->project_id = $this->projectId;
        $emailEvent->name = 'Тест реги';
        $emailEvent->is_active = 1;
        $emailEvent->event_id = EmailEvent::EVENT_REGISTER;
        $emailEvent->title = 'Заголовок';
        $emailEvent->body = 'Тело';
        $emailEvent->webhook_url = 'https://api.apimonster.ru/webhooks/6/2/18/f3d92686721cac1c241b820fc6421221/';
        $emailEvent->day = date('j');
        $emailEvent->hour = date('H');
        $emailEvent->limit = 0;

        self::assertTrue($emailEvent->save());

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

        ConsoleHelper::yiiCommand('email-event/process-event');
        ConsoleHelper::yiiCommand('email-event/process-event');

        self::assertEquals(2, EmailEventLog::find()->where(['project_id' => $this->projectId, 'status_id' => EmailEventLog::STATUS_ID_NEW])->count());

        ConsoleHelper::yiiCommand('email-event/process-log');
        ConsoleHelper::yiiCommand('email-event/process-log');

        self::assertEquals(2, Customer::find()->where(['project_id' => $this->projectId])->count());
        self::assertEquals(2, EmailEventLog::find()->where(['project_id' => $this->projectId, 'status_id' => EmailEventLog::STATUS_ID_SUCCESS])->count());
        self::assertEquals(2, EventQueue::find()->where(['project_id' => $this->projectId, 'event_id' => EventQueue::EVENT_REGISTER, 'status_id' => EventQueue::STATUS_ID_SUCCESS])->count());
        self::assertEquals(2, WebhookLog::find()->where(['project_id' => $this->projectId])->count());
    }
    public function testDuplicate()
    {
        $I = $this->tester;

        Customer::deleteAll(['project_id' => $this->projectId]);
        EmailEvent::deleteAll(['project_id' => $this->projectId]);
        WebhookLog::deleteAll(['project_id' => $this->projectId]);

        self::assertEquals(0, Customer::find()->where(['project_id' => $this->projectId])->count());
        self::assertEquals(0, EmailEvent::find()->where(['project_id' => $this->projectId])->count());
        self::assertEquals(0, EmailEventLog::find()->where(['project_id' => $this->projectId])->count());
        self::assertEquals(0, WebhookLog::find()->where(['project_id' => $this->projectId])->count());

        $emailEvent = new EmailEvent();
        $emailEvent->user_id = $this->userId;
        $emailEvent->project_id = $this->projectId;
        $emailEvent->name = 'Тест реги';
        $emailEvent->is_active = 1;
        $emailEvent->event_id = EmailEvent::EVENT_REGISTER;
        $emailEvent->title = 'Заголовок';
        $emailEvent->body = 'Тело';
        $emailEvent->webhook_url = 'https://api.apimonster.ru/webhooks/6/2/18/f3d92686721cac1c241b820fc6421221/';
        $emailEvent->day = date('j');
        $emailEvent->hour = date('H');
        $emailEvent->limit = 0;

        self::assertTrue($emailEvent->save());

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

        ConsoleHelper::yiiCommand('email-event/process-event');
        ConsoleHelper::yiiCommand('email-event/process-event');

        self::assertEquals(2, EmailEventLog::find()->where(['project_id' => $this->projectId, 'status_id' => EmailEventLog::STATUS_ID_NEW])->count());

        ConsoleHelper::yiiCommand('email-event/process-log');
        ConsoleHelper::yiiCommand('email-event/process-log');

        $eventLog = EmailEventLog::findOne(['project_id' => $this->projectId]);

        ConsoleHelper::yiiCommand('email-event/process-log ' . $eventLog->id);
        ConsoleHelper::yiiCommand('email-event/process-log ' . $eventLog->id);

        self::assertEquals(2, WebhookLog::find()->where(['project_id' => $this->projectId])->count());
    }

    public function testSetExternalId()
    {
        $I = $this->tester;

        Customer::deleteAll(['project_id' => $this->projectId]);
        EmailEvent::deleteAll(['project_id' => $this->projectId]);

        self::assertEquals(0, Customer::find()->where(['project_id' => $this->projectId])->count());
        self::assertEquals(0, EmailEvent::find()->where(['project_id' => $this->projectId])->count());
        self::assertEquals(0, EmailEventLog::find()->where(['project_id' => $this->projectId])->count());

        $emailEvent = new EmailEvent();
        $emailEvent->user_id = $this->userId;
        $emailEvent->project_id = $this->projectId;
        $emailEvent->name = 'Тест реги';
        $emailEvent->is_active = 1;
        $emailEvent->event_id = EmailEvent::EVENT_REGISTER;
        $emailEvent->title = 'Заголовок';
        $emailEvent->body = 'Тело';
        $emailEvent->webhook_url = 'https://api.apimonster.ru/webhooks/6/2/18/f3d92686721cac1c241b820fc6421221/';
        $emailEvent->day = date('j');
        $emailEvent->hour = date('H');
        $emailEvent->limit = 0;

        self::assertTrue($emailEvent->save());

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

        ConsoleHelper::yiiCommand('email-event/process-event');
        ConsoleHelper::yiiCommand('email-event/process-event');

        self::assertEquals(2, EmailEventLog::find()->where(['project_id' => $this->projectId, 'status_id' => EmailEventLog::STATUS_ID_NEW])->count());

        ConsoleHelper::yiiCommand('email-event/process-log');
        ConsoleHelper::yiiCommand('email-event/process-log');

        self::assertEquals(2, Customer::find()->where(['project_id' => $this->projectId])->count());
        self::assertEquals(2, EmailEventLog::find()->where(['project_id' => $this->projectId, 'status_id' => EmailEventLog::STATUS_ID_SUCCESS])->count());

        $emailEventLog = EmailEventLog::findOne(['project_id' => $this->projectId]);

        $taskId = uniqid('task-', true);
        $params = [
            'id' => $emailEventLog->id,
            'external_task_id' => $taskId,
        ];
        $I->sendPost('/email-event-log/set-external-task-id', $params);
        $I->seeResponseCodeIs(200);

        self::assertEquals(1, EmailEventLog::find()->where(['project_id' => $this->projectId, 'external_task_id' => $taskId])->count());
    }

    public function testBalanceDebitNotify()
    {
        $I = $this->tester;

        Customer::deleteAll(['project_id' => $this->projectId]);
        EmailEvent::deleteAll(['project_id' => $this->projectId]);

        self::assertEquals(0, Customer::find()->where(['project_id' => $this->projectId])->count());
        self::assertEquals(0, EmailEvent::find()->where(['project_id' => $this->projectId])->count());
        self::assertEquals(0, EmailEventLog::find()->where(['project_id' => $this->projectId])->count());

        $emailEvent = new EmailEvent();
        $emailEvent->user_id = $this->userId;
        $emailEvent->project_id = $this->projectId;
        $emailEvent->name = 'Тест реги';
        $emailEvent->is_active = 1;
        $emailEvent->event_id = EmailEvent::EVENT_NOTIFICATION_OF_A_DEBIT_FROM_BALANCE;
        $emailEvent->title = 'Заголовок';
        $emailEvent->body = 'Скоро спишем {{rate_cost}}, текущий баланс {{balance}} ';
        $emailEvent->webhook_url = 'https://api.apimonster.ru/webhooks/6/2/18/f3d92686721cac1c241b820fc6421221/';
        $emailEvent->day = date('j');
        $emailEvent->hour = date('H');
        $emailEvent->limit = 0;

        self::assertTrue($emailEvent->save());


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
                    'email' => 'test3@billing.ru',
                    'phone' => '7999000003',
                ],
                'code' => 200
            ],
            [
                'params' => [
                    'email' => 'test4@billing.ru',
                    'phone' => '7999000004',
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

        Customer::updateAll(['created_at' => time() - 86400 * 31], ['email' => 'test1@billing.ru']);
        Customer::updateAll(['created_at' => time() - 86400 * 31], ['email' => 'test2@billing.ru']);
        Customer::updateAll(['created_at' => time() - 86400 * 31], ['email' => 'test4@billing.ru']);
        Customer::updateAll(['balance' => -1], ['email' => 'test3@billing.ru']);

        $products = [
            [
                'name' => 'product_base',
                'purchase_type' => Product::PURCHASE_TYPE_SUBSCRIPTION,
                'is_auto_create_instance' => 1,
                'free_period' => 30,
                'is_default' => 1
            ],
            [
                'name' => 'product_free',
                'purchase_type' => Product::PURCHASE_TYPE_SUBSCRIPTION,
                'is_auto_create_instance' => 1,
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
                'name' => 't_0',
                'cost' => 0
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
                    'rate_id' => Rate::find()->select('id')->where(['name' => 'product_base_t_1000'])->scalar(),
                    'customer_id' => Customer::find()->select('id')->where(['email' => 'test2@billing.ru'])->scalar(),
                ],
                'code' => 200,
                'transactions' => [
                ]
            ],
            [
                'params' => [
                    'product_id' => Product::find()->select('id')->where(['name' => 'product_free'])->scalar(),
                    'rate_id' => Rate::find()->select('id')->where(['name' => 'product_free_t_0'])->scalar(),
                    'customer_id' => Customer::find()->select('id')->where(['email' => 'test4@billing.ru'])->scalar(),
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

            foreach ($case['transactions'] as $transaction) {
                $exists = Transaction::find()->where(['action_id' => $transaction['action_id'], 'amount_abs' => $transaction['amount']])->exists();
                self::assertTrue($exists);
            }
        }


        ConsoleHelper::yiiCommand('email-event/process-event');
        ConsoleHelper::yiiCommand('email-event/process-event');

        self::assertEquals(2, EmailEventLog::find()->where(['project_id' => $this->projectId, 'status_id' => EmailEventLog::STATUS_ID_NEW])->count());
        self::assertEquals(0, EmailEventLog::find()
            ->andWhere(['project_id' => $this->projectId])
            ->andWhere('body LIKE "%{{%"')
            ->count()
        );

        ConsoleHelper::yiiCommand('email-event/process-log');
        ConsoleHelper::yiiCommand('email-event/process-log');

        self::assertEquals(4, Customer::find()->where(['project_id' => $this->projectId])->count());
        self::assertEquals(2, EmailEventLog::find()->where(['project_id' => $this->projectId, 'status_id' => EmailEventLog::STATUS_ID_SUCCESS])->count());

    }


}