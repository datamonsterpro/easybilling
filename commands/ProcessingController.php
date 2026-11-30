<?php

namespace app\commands;

use app\components\common\AppConsoleController;
use app\components\helpers\HashHelper;
use app\components\Logger;
use app\models\BalanceChangeLog;
use app\models\Customer;
use app\models\CustomerDiscount;
use app\models\CustomerPromisedPayment;
use app\models\EventQueue;
use app\models\Product;
use app\models\Rate;
use app\models\Subscription;
use app\models\Transaction;
use Yii;

class ProcessingController extends AppConsoleController
{

    public function actionPromisedPayments()
    {
        /**
         * @var $models CustomerPromisedPayment[]
         */
        $models = CustomerPromisedPayment::find()
            ->andWhere(['<=', 'expires_at', time()])
            ->andWhere(['status_id' => CustomerPromisedPayment::STATUS_ID_NEW])
            ->all();

        Logger::trace('Found: ' . count($models));

        foreach ($models as $model) {
            Logger::trace('Processing: ' . $model->id);
            $db = Yii::$app->db;
            $transaction = $db->beginTransaction();
            try {
                $model->status_id = CustomerPromisedPayment::STATUS_ID_IN_PROCESSING;
                $model->save();

                $comment = 'Списание по обещанному платежу';
                $amount = $model->amount;
                $externalTransactionId = 'pm_' . $model->id;
                Transaction::addOutgoing(
                    $model->customer_id,
                    null,
                    null,
                    Transaction::TYPE_ID_CORRECTION,
                    Transaction::CATEGORY_ID_OUTGOING_OTHER,
                    $externalTransactionId,
                    $amount,
                    $comment
                );

                $model->closed_at = time();
                $model->status_id = CustomerPromisedPayment::STATUS_ID_DEBITED;
                $model->save();
                $transaction->commit();
            } catch (\Exception $e) {
                $transaction->rollBack();
                Yii::error($e->getMessage(), __METHOD__);
                Logger::error($e->getMessage());
            } catch (\Throwable $e) {
                $transaction->rollBack();
                Yii::error($e->getMessage(), __METHOD__);
                Logger::error($e->getMessage());
            }
        }
    }

    public function actionSubscriptionsFree()
    {
        $subscriptions = Subscription::find()
            ->andWhere(['is_free_period' => 1])
            ->andWhere(['<=', 'free_period_end_date_at', time()])
            ->limit(5000)
            ->all();

        Logger::trace('Found:' . count($subscriptions));

        /**
         * @var $subscriptions Subscription[]
         */
        foreach ($subscriptions as $subscription) {

            $db = Yii::$app->db;
            $transaction = $db->beginTransaction();

            try {
                /**
                 * @var $rate Rate
                 */
                $rate = Rate::findOne($subscription->rate_id);
                $cost = $rate->cost;
                $amount = Subscription::getRemainingAmount($cost, time());
                $remainingDays = Subscription::getRemainingDays(time());
                $comment = 'Бесплатный период закончен. Списание за услуги по тарифу "' . $rate->name . '" (' . $rate->cost . '/мес) за остаток дней в месяце: ' . $remainingDays;
                Transaction::addOutgoing(
                    $subscription->customer_id,
                    $subscription->product_id,
                    $subscription->rate_id,
                    Transaction::TYPE_ID_REAL,
                    Transaction::CATEGORY_ID_OUTGOING_SUBSCRIPTION,
                    HashHelper::getUuid4Hash(),
                    $amount,
                    $comment
                );
                $subscription->is_free_period = 0;
                $subscription->free_period_processed_at = time();
                if (!$subscription->save()) {
                    Logger::error($subscription->errors);
                }
                $transaction->commit();
            } catch (\Exception $e) {
                $transaction->rollBack();
                Yii::error($e->getMessage(), __METHOD__);
                Logger::error($e->getMessage());
            } catch (\Throwable $e) {
                $transaction->rollBack();
                Yii::error($e->getMessage(), __METHOD__);
                Logger::error($e->getMessage());
            }
        }
    }

    public function actionSubscriptionsPaid($projectId = null, $customerId = null, $force = 0)
    {
        if (!$projectId) {
            $projectId = null;
        }

        if (!$customerId) {
            $customerId = null;
        }

        if ($force) {
            $subscriptions = Subscription::find()
                ->andFilterWhere(['project_id' => $projectId])
                ->andFilterWhere(['customer_id' => $customerId])
                ->limit(5000)
                ->all();
        } else {
            $subscriptions = Subscription::find()
                ->andWhere(['is_free_period' => 0])
                ->andWhere(['<=', 'debiting_date_at', time()])
                ->andFilterWhere(['project_id' => $projectId])
                ->andFilterWhere(['customer_id' => $customerId])
                ->limit(5000)
                ->all();
        }

        Logger::trace('Found:' . count($subscriptions));

        /**
         * @var $subscriptions Subscription[]
         */
        foreach ($subscriptions as $subscription) {
            /**
             * @var $rate Rate
             */
            $rate = Rate::findOne($subscription->rate_id);

            $db = Yii::$app->db;
            $transaction = $db->beginTransaction();

            try {
                $comment = null;
                switch ($rate->payment_period) {
                    case Rate::PAYMENT_PERIOD_DAILY:
                        $comment = 'Предоплата за услуги по тарифу "' . $rate->name . '" (' . $rate->cost . '/день) за следующий день';
                        break;
                    case Rate::PAYMENT_PERIOD_FIRST_DAY_OF_MONTH:
                        $comment = 'Предоплата за услуги по тарифу "' . $rate->name . '" (' . $rate->cost . '/мес) за следующий месяц';
                        break;
                }
                $amount = $rate->cost;
                $externalTransactionId = date('Y-m') . '-' . $subscription->id;

                $t = Transaction::find()
                    ->where(
                        [
                            'project_id' => $subscription->project_id,
                            'external_transaction_id' => $externalTransactionId,
                            'customer_id' => $subscription->customer_id,
                        ]
                    )
                    ->one();
                if ($t) {
                    $msg = 'Транзакция с external_transaction_id = ' . $externalTransactionId . ' уже есть';
                    Logger::warning($msg);
                } else {
                    Transaction::addOutgoing(
                        $subscription->customer_id,
                        $subscription->product_id,
                        $subscription->rate_id,
                        Transaction::TYPE_ID_REAL,
                        Transaction::CATEGORY_ID_OUTGOING_SUBSCRIPTION,
                        $externalTransactionId,
                        $amount,
                        $comment
                    );

                    $customerDiscounts = CustomerDiscount::find()
                        ->andWhere(
                            [
                                'customer_id' => $subscription->customer_id
                            ]
                        )
                        ->andWhere(['>=', 'expires_at', time()])
                        ->all();

                    /**
                     * @var $customerDiscounts CustomerDiscount[]
                     */
                    foreach ($customerDiscounts as $customerDiscount) {
                        $product = Product::findOne($customerDiscount->product_id);
                        $comment = 'Возврат по скидке ' . $customerDiscount->discount_percent . '% к сумме ' . $rate->cost . ' тарифа "' . $rate->name . '" в продукте "' . $product->name . '"';
                        $amount = $customerDiscount->discount_amount;
                        Transaction::addIncome($subscription->customer_id, Transaction::TYPE_ID_CORRECTION, Transaction::PAYMENT_TYPE_ID_SYSTEM, null, $amount, $comment, $subscription->product_id, $subscription->rate_id, $customerDiscount->id);
                    }

                    $subscription->is_free_period = 0;
                    $subscription->debiting_date_at = Subscription::getDebitingDateAt($rate->payment_period, time());
                    $subscription->debiting_processed_at = time();
                    if (!$subscription->save()) {
                        Logger::error($subscription->errors);
                    }
                }
                $transaction->commit();
                Logger::success($subscription->id);
            } catch (\Exception $e) {
                $transaction->rollBack();
                Yii::error($e->getMessage(), __METHOD__);
                Logger::error($e->getMessage());
            } catch (\Throwable $e) {
                $transaction->rollBack();
                Yii::error($e->getMessage(), __METHOD__);
                Logger::error($e->getMessage());
            }
        }
    }

    public function actionCalcBalance($id = null)
    {
        if ($id) {
            $customersId = [$id];
        } else {
            $customersId = Transaction::find()
                ->select('customer_id')
                ->where(['>=', 'created_at', time() - 86400])
                ->groupBy('customer_id')
                ->asArray()
                ->column();
        }

        Logger::trace('Found: ' . count($customersId));

        foreach ($customersId as $customerId) {
            Logger::trace('Processing customer: ' . $customerId);

            $customer = Customer::findOne($customerId);

            if ($customer) {
                $balance = Transaction::find()
                    ->select('sum(amount)')
                    ->where(['customer_id' => $customerId])
                    ->scalar();

                $newBalance = round($balance, 2);
                $oldBalance = round($customer->balance, 2);

                Logger::trace(' - new balance: ' . $newBalance . ', current balance: ' . $oldBalance);
                if ($oldBalance !== $newBalance) {
                    Customer::updateAll(['balance' => $balance], ['id' => $customerId]);
                    $log = new BalanceChangeLog();
                    $log->customer_id = $customerId;
                    $log->user_id = $customer->user_id;
                    $log->project_id = $customer->project_id;
                    $log->balance_new = $balance;
                    $log->balance_prev = $customer->balance;
                    $log->save();

                    if ($log->balance_prev >= 0 && $log->balance_new < 0) {
                        EventQueue::add($customerId, EventQueue::EVENT_BALANCE_IS_OVER);
                    }

                    if ($log->balance_new > $log->balance_prev) {
                        EventQueue::add($customerId, EventQueue::EVENT_BALANCE_REPLENISHED);
                    }

                    Logger::success(' - - updated: ' . $balance);
                } else {
                    Logger::warning(' - no changes');
                }
            }
        }
    }

}