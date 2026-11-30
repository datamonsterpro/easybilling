<?php

namespace app\models;

use app\components\common\AppModel;
use app\components\helpers\DateHelper;
use yii\base\Exception;

/**
 * This is the model class for table "subscription".
 *
 * @property int $id
 * @property int $user_id
 * @property int $project_id
 * @property int $customer_id
 * @property int $product_id
 * @property int $product_instance_id
 * @property int $rate_id
 * @property int $is_free_period
 * @property int $free_period_end_date_at
 * @property int $free_period_processed_at
 * @property int|null $closed_at
 * @property int $debiting_date_at
 * @property int $debiting_processed_at
 * @property int $expires_at
 * @property int $created_at
 *
 * @property Customer $customer
 * @property Product $product
 * @property ProductInstance $productInstance
 * @property Project $project
 * @property Rate $rate
 * @property User $user
 */
class Subscription extends AppModel
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'subscription';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['closed_at'], 'default', 'value' => null],
            [['user_id', 'project_id', 'customer_id', 'product_id', 'product_instance_id', 'rate_id', 'is_free_period', 'expires_at', 'created_at', 'debiting_date_at'], 'required'],
            [['user_id', 'project_id', 'customer_id', 'product_id', 'product_instance_id', 'rate_id', 'is_free_period', 'free_period_end_date_at', 'free_period_processed_at', 'closed_at', 'expires_at', 'created_at', 'debiting_date_at', 'debiting_processed_at'], 'integer'],
            [['customer_id', 'product_id', 'product_instance_id'], 'unique', 'targetAttribute' => ['customer_id', 'product_id', 'product_instance_id']],
            [['customer_id'], 'exist', 'skipOnError' => true, 'targetClass' => Customer::class, 'targetAttribute' => ['customer_id' => 'id']],
            [['product_id'], 'exist', 'skipOnError' => true, 'targetClass' => Product::class, 'targetAttribute' => ['product_id' => 'id']],
            [['product_instance_id'], 'exist', 'skipOnError' => true, 'targetClass' => ProductInstance::class, 'targetAttribute' => ['product_instance_id' => 'id']],
            [['project_id'], 'exist', 'skipOnError' => true, 'targetClass' => Project::class, 'targetAttribute' => ['project_id' => 'id']],
            [['rate_id'], 'exist', 'skipOnError' => true, 'targetClass' => Rate::class, 'targetAttribute' => ['rate_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'project_id' => 'Project ID',
            'customer_id' => 'Customer ID',
            'product_id' => 'Product ID',
            'product_instance_id' => 'Product Instance ID',
            'rate_id' => 'Rate ID',
            'is_free_period' => 'Is Free Period',
            'free_period_end_date_at' => 'Free Period End Date At',
            'free_period_processed_at' => 'Free Period Processed At',
            'closed_at' => 'Closed At',
            'debiting_processed_at' => 'debiting_processed_at',
            'expires_at' => 'Expires At',
            'created_at' => 'Created At',
        ];
    }

    /**
     * Gets query for [[Customer]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCustomer()
    {
        return $this->hasOne(Customer::class, ['id' => 'customer_id']);
    }

    /**
     * Gets query for [[Product]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProduct()
    {
        return $this->hasOne(Product::class, ['id' => 'product_id']);
    }

    /**
     * Gets query for [[ProductInstance]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProductInstance()
    {
        return $this->hasOne(ProductInstance::class, ['id' => 'product_instance_id']);
    }

    /**
     * Gets query for [[Project]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProject()
    {
        return $this->hasOne(Project::class, ['id' => 'project_id']);
    }

    /**
     * Gets query for [[Rate]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRate()
    {
        return $this->hasOne(Rate::class, ['id' => 'rate_id']);
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public static function getFreePeriodEndDateAt($customerCreatedAt, $freePeriod)
    {
        $days = DateHelper::getDiffDaysCount($customerCreatedAt, time());
        $result = null;
        if ($days < $freePeriod) {
            $result = DateHelper::formatAsTo(time() + ($freePeriod - $days) * 86400);
        }
        return $result;
    }

    public function afterDelete()
    {
        if (!$this->is_free_period) {
            /**
             * @var $rate Rate
             */
            $rate = Rate::findOne($this->rate_id);
            $cost = $rate->cost;

            $amount = self::getRemainingAmount($cost, time());
            $remainingDays = self::getRemainingDays(time());
            $comment = 'Возврат за услуги по тарифу "' . $rate->name . '" (' . $rate->cost . '/мес) за остаток дней в месяце: ' . $remainingDays;
            Transaction::addIncome($this->customer_id, Transaction::TYPE_ID_REAL, Transaction::PAYMENT_TYPE_ID_SYSTEM, null, $amount, $comment);
        }
        parent::afterDelete();
    }

    public static function getRemainingDays($ts)
    {
        $monthDays = date('t', $ts);
        $currentDay = date('j', $ts);
        return $monthDays - $currentDay - 1;
    }

    public static function getRemainingAmount($cost, $ts)
    {
        $monthDays = date('t', $ts);
        $remainingDays = self::getRemainingDays($ts);
        $paidPart = round($remainingDays / $monthDays, 2);
        return ceil($cost * $paidPart);
    }

    public static function getDebitingDateAt($ratePaymentPeriod, $ts)
    {
        $result = null;
        switch ($ratePaymentPeriod) {
            case Rate::PAYMENT_PERIOD_DAILY:
                $result = DateHelper::formatAsFrom($ts + 86400);
                break;
            case Rate::PAYMENT_PERIOD_FIRST_DAY_OF_MONTH:
                $result = DateHelper::getFirstDayOfMonth(DateHelper::getNextMonthTimestamp($ts));
                break;
        }
        return $result;
    }

    /**
     * @param $userId
     * @param $projectId
     * @param $customerId
     * @param $productId
     * @param $productInstanceId
     * @param $rateId
     * @param $skipTransactionRemainingDays
     * @return Subscription
     * @throws \Throwable
     * @throws \yii\base\InvalidConfigException
     * @throws \yii\db\Exception
     * @throws \yii\db\StaleObjectException
     */
    public static function add($userId, $projectId, $customerId, $productId, $productInstanceId, $rateId, $skipTransactionRemainingDays)
    {
        $oldSubscriptions = Subscription::find()
            ->where(
                [
                    'customer_id' => $customerId,
                    'product_id' => $productId,
                    'product_instance_id' => $productInstanceId,
                ]
            )
            ->all();

        foreach ($oldSubscriptions as $oldSubscription) {
            $oldSubscription->delete();
        }

        $customer = Customer::findOne(['id' => $customerId, 'project_id' => $projectId]);
        $product = Product::findOne(['id' => $productId, 'project_id' => $projectId]);
        $rate = Rate::findOne(['id' => $rateId]);

        if (!$customer) {
            throw new Exception('Кастомер не найден, id = ' . $customerId);
        }

        if (!$rate) {
            throw new Exception('Тариф не найден, id = ' . $rateId);
        }

        $freePeriodEndDateAt = Subscription::getFreePeriodEndDateAt($customer->created_at, $product->free_period);

        $subscription = new Subscription();
        $subscription->user_id = $userId;
        $subscription->project_id = $projectId;
        $subscription->customer_id = $customerId;
        $subscription->product_id = $productId;
        $subscription->product_instance_id = $productInstanceId;
        $subscription->rate_id = $rateId;
        if ($freePeriodEndDateAt) {
            $subscription->is_free_period = 1;
            $subscription->free_period_end_date_at = $freePeriodEndDateAt;
            $subscription->debiting_date_at = Subscription::getDebitingDateAt($rate->payment_period, $freePeriodEndDateAt);
        } else {
            $subscription->is_free_period = 0;
            $subscription->debiting_date_at = Subscription::getDebitingDateAt($rate->payment_period, time());
        }

        $subscription->expires_at = 0;
        if ($subscription->save()) {
            $log = new SubscriptionChangeLog();
            $log->user_id = $subscription->user_id;
            $log->project_id = $subscription->project_id;
            $log->customer_id = $subscription->customer_id;
            $log->product_id = $subscription->product_id;
            $log->product_instance_id = $subscription->product_instance_id;
            $log->action_id = SubscriptionChangeLog::ACTION_ID_CHANGE;
            $log->rate_id = $subscription->rate_id;
            $log->save();

            if (!$subscription->is_free_period) {
                if (!$skipTransactionRemainingDays) {
                    /**
                     * @var $rate Rate
                     */
                    $rate = Rate::findOne($subscription->rate_id);
                    $cost = $rate->cost;
                    $amount = Subscription::getRemainingAmount($cost, time());
                    $remainingDays = Subscription::getRemainingDays(time());
                    $comment = 'Списание за услуги по тарифу "' . $rate->name . '" (' . $rate->cost . '/мес) за остаток дней в месяце: ' . $remainingDays;
                    Transaction::addOutgoing($subscription->customer_id, $subscription->product_id, $subscription->rate_id, Transaction::TYPE_ID_REAL, Transaction::CATEGORY_ID_OUTGOING_SUBSCRIPTION, null, $amount, $comment);
                }
            }
        }

        return $subscription;
    }


}
