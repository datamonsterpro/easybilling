<?php

namespace api\Processing;

use app\components\common\AppCodeceptionUnit;
use app\components\helpers\ConsoleHelper;
use app\components\helpers\HashHelper;
use app\models\BalanceChangeLog;
use app\models\Customer;
use app\models\EventQueue;
use app\models\Log;
use app\models\Product;
use app\models\ProductInstance;
use app\models\Rate;
use app\models\Subscription;
use app\models\SubscriptionChangeLog;
use app\models\TgstatPost;
use app\models\Transaction;
use Mpdf\Tag\Tr;

/**
 * Class IndexActionTest
 * @package api\Common
 */
class CalcBalanceTest extends AppCodeceptionUnit
{
    /**
     * @var \ApiTester
     */
    protected $tester;

    public function testCommon()
    {
        $I = $this->tester;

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
                        'amount' => 1000,
                    ],
                    [
                        'action_id' => Transaction::ACTION_ID_OUTGOING,
                        'category_id' => Transaction::CATEGORY_ID_OUTGOING_SUBSCRIPTION,
                        'amount' => 400,
                    ]
                ],
                'balance' => 600
            ],
            [
                'params' => [
                    'email' => 'test2@billing.ru',
                    'phone' => '7999000002',
                    'external_id' => '123',
                    'contract_id' => '456'
                ],
                'code' => 200,
                'transactions' => [
                    [
                        'action_id' => Transaction::ACTION_ID_INCOME,
                        'amount' => 1000,
                    ],
                    [
                        'action_id' => Transaction::ACTION_ID_OUTGOING,
                        'category_id' => Transaction::CATEGORY_ID_OUTGOING_SUBSCRIPTION,
                        'amount' => 200,
                    ]
                ],
                'balance' => 800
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
        }

        ConsoleHelper::yiiCommand('processing/calc-balance');
        ConsoleHelper::yiiCommand('processing/calc-balance');

        self::assertEquals(0, Log::find()->count());

        foreach ($cases as $case) {
            $customer = Customer::findOne(['email' => $case['params']['email']]);
            self::assertEquals($case['balance'], $customer->balance);
        }

        self::assertEquals(2, BalanceChangeLog::find()->where(['project_id' => $this->projectId])->count());

    }

    public function testBalanceIsOver()
    {
        $I = $this->tester;

        self::assertEquals(0, EventQueue::find()->where(['project_id' => $this->projectId])->count());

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

        self::assertEquals(0, Log::find()->count());

        self::assertEquals(6, BalanceChangeLog::find()->where(['project_id' => $this->projectId])->count());
        self::assertEquals(1, EventQueue::find()->where(['project_id' => $this->projectId, 'event_id' => EventQueue::EVENT_BALANCE_IS_OVER])->count());
        self::assertEquals(2, EventQueue::find()->where(['project_id' => $this->projectId, 'event_id' => EventQueue::EVENT_BALANCE_REPLENISHED])->count());

    }
}