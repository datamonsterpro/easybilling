<?php

namespace app\models;

use app\components\common\AppModel;
use app\components\helpers\DateHelper;
use Yii;

/**
 * This is the model class for table "transaction".
 *
 * @property int $id
 * @property int $user_id
 * @property int $project_id
 * @property int $customer_id
 * @property int|null $product_id
 * @property int|null $rate_id
 * @property int $type_id
 * @property int $action_id
 * @property int $payment_type_id
 * @property int $category_id
 * @property int $customer_discount_id
 * @property int $customer_promised_payment_id
 * @property string $external_transaction_id
 * @property string|null $comment
 * @property float $amount
 * @property float $amount_abs
 * @property int $created_at
 * @property int $day_created_at
 * @property int $month_created_at
 * @property int $year_created_at
 *
 * @property Customer $customer
 * @property Product $product
 * @property Project $project
 * @property Rate $rate
 * @property User $user
 */
class Transaction extends AppModel
{


    const TYPE_ID_REAL = 1;
    const TYPE_ID_TEST = 2;
    const TYPE_ID_CORRECTION = 3;
    const ACTION_ID_INCOME = 1;
    const ACTION_ID_OUTGOING = 2;
    const PAYMENT_TYPE_ID_CARD = 1;
    const PAYMENT_TYPE_ID_INVOICE = 2;
    const PAYMENT_TYPE_ID_CARD_TO_CARD = 3;
    const PAYMENT_TYPE_ID_MANUAL = 4;
    const PAYMENT_TYPE_ID_SYSTEM = 5;

    const CATEGORY_ID_INCOME = 1;
    const CATEGORY_ID_OUTGOING_TRAFFIC = 3;
    const CATEGORY_ID_OUTGOING_SUBSCRIPTION = 4;
    const CATEGORY_ID_OUTGOING_OTHER = 10;

    const AMOUNT_MIN = 0.01;
    const AMOUNT_MAX = 99999999;

    public static function getActionList()
    {
        return [
            self::ACTION_ID_INCOME => 'Пополнение',
            self::ACTION_ID_OUTGOING => 'Списание',
        ];
    }

    public static function getTypeList()
    {
        return [
            self::TYPE_ID_REAL => 'Реальный платеж',
            self::TYPE_ID_TEST => 'Тестовая операция',
            self::TYPE_ID_CORRECTION => 'Коррекция баланса',
        ];
    }

    public static function getPaymentTypeList()
    {
        return [
            self::PAYMENT_TYPE_ID_CARD => 'Оплата картой',
            self::PAYMENT_TYPE_ID_INVOICE => 'Оплата по счету',
            self::PAYMENT_TYPE_ID_CARD_TO_CARD => 'Перевод на карту',
            self::PAYMENT_TYPE_ID_MANUAL => 'Ручной перевод',
            self::PAYMENT_TYPE_ID_SYSTEM => 'Системный перевод',
        ];
    }


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'transaction';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['product_id', 'rate_id', 'comment'], 'default', 'value' => null],
            [['user_id', 'project_id', 'customer_id', 'type_id', 'action_id', 'amount', 'created_at', 'category_id'], 'required'],
            [['user_id', 'project_id', 'customer_id', 'product_id', 'rate_id', 'type_id', 'action_id', 'payment_type_id', 'created_at', 'customer_discount_id', 'category_id', 'day_created_at', 'month_created_at', 'year_created_at'], 'integer'],
            [['amount', 'amount_abs'], 'number', 'max' => self::AMOUNT_MAX],
            [['external_transaction_id'], 'string', 'max' => 50],
            [['comment'], 'string', 'max' => 255],
            [['type_id'], 'in', 'range' => array_keys(self::getTypeList())],
            [['payment_type_id'], 'in', 'range' => array_keys(self::getPaymentTypeList())],
            [['category_id'], 'in', 'range' => array_keys(self::getCategoryList())],
            [['action_id'], 'in', 'range' => array_keys(self::getActionList())],
            [['customer_id'], 'exist', 'skipOnError' => true, 'targetClass' => Customer::class, 'targetAttribute' => ['customer_id' => 'id']],
            [['product_id'], 'exist', 'skipOnError' => true, 'targetClass' => Product::class, 'targetAttribute' => ['product_id' => 'id']],
            [['project_id'], 'exist', 'skipOnError' => true, 'targetClass' => Project::class, 'targetAttribute' => ['project_id' => 'id']],
            [['rate_id'], 'exist', 'skipOnError' => true, 'skipOnEmpty' => true, 'targetClass' => Rate::class, 'targetAttribute' => ['rate_id' => 'id']],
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
            'rate_id' => 'Rate ID',
            'type_id' => 'Type ID',
            'action_id' => 'Action ID',
            'payment_type_id' => 'Payment Type ID',
            'external_transaction_id' => 'External Transaction ID',
            'comment' => 'Comment',
            'amount' => 'Amount',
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

    public static function add($customerId, $productId, $rateId, $typeId, $actionId, $paymentTypeId, $categoryId, $externalTransactionId, $amount, $comment = null, $customerDiscountId = null, $customerPromisedId = null, $createdAt = null)
    {
        $customer = Customer::findOne($customerId);
        $result = null;

        if (!$rateId) {
            $rateId = null;
        }

        if ($externalTransactionId && trim($externalTransactionId)) {
            $externalTransactionId = (string)$externalTransactionId;
        }

        if ($customer) {
            $model = new Transaction();
            $model->user_id = $customer->user_id;
            $model->project_id = $customer->project_id;
            $model->customer_id = $customerId;
            $model->rate_id = $rateId;
            $model->type_id = $typeId;
            $model->product_id = $productId;
            $model->action_id = $actionId;
            $model->payment_type_id = $paymentTypeId;
            $model->category_id = $categoryId;
            $model->external_transaction_id = $externalTransactionId;
            $model->customer_discount_id = $customerDiscountId;
            $model->customer_promised_payment_id = $customerPromisedId;
            $model->amount = $amount;
            $model->amount_abs = abs($amount);
            $model->comment = $comment;

            if ($createdAt) {
                $model->created_at = $createdAt;
            }

            if ($model->save()) {
                $result = $model->id;
            } else {
                $result = $model->errors;
            }
        }
        return $result;
    }

    public static function addIncome($customerId, $typeId, $paymentTypeId, $externalTransactionId, $amount, $comment = null, $productId = null, $rateId = null, $customerDiscountId = null, $customerPromisedId = null, $invoiceId = null, $createdAt = null)
    {
        $categoryId = self::CATEGORY_ID_INCOME;
        $result = self::add($customerId, $productId, $rateId, $typeId, self::ACTION_ID_INCOME, $paymentTypeId, $categoryId, $externalTransactionId, $amount, $comment, $customerDiscountId, $customerPromisedId, $createdAt);
        if ($result) {
            if (in_array($paymentTypeId, [
                self::PAYMENT_TYPE_ID_CARD,
                self::PAYMENT_TYPE_ID_INVOICE,
                self::PAYMENT_TYPE_ID_CARD_TO_CARD,
                self::PAYMENT_TYPE_ID_MANUAL
            ])) {
                $customer = Customer::findOne($customerId);
                if ($customer) {
                    $productDiscounts = ProductDiscount::find()
                        ->where(['project_id' => $customer->project_id])
                        ->orderBy(['period' => SORT_DESC])
                        ->all();
                    /**
                     * @var $productDiscounts ProductDiscount[]
                     */
                    foreach ($productDiscounts as $productDiscount) {

                        /**
                         * @var $subscription Subscription
                         */
                        $subscription = Subscription::find()
                            ->where(['customer_id' => $customerId, 'product_id' => $productDiscount->product_id])
                            ->one();

                        if ($subscription) {
                            $rate = Rate::findOne($subscription->rate_id);
                            if ($rate) {
                                $minAmount = $productDiscount->period * $rate->cost;
                                if ($amount >= $minAmount) {
                                    $customerDiscount = new CustomerDiscount();
                                    $customerDiscount->user_id = $customer->user_id;
                                    $customerDiscount->project_id = $customer->project_id;
                                    $customerDiscount->product_id = $productDiscount->product_id;
                                    $customerDiscount->customer_id = $customer->id;
                                    $customerDiscount->rate_id = $subscription->rate_id;
                                    $customerDiscount->discount_percent = $productDiscount->discount;
                                    $customerDiscount->discount_amount = ceil($rate->cost * $productDiscount->discount / 100);
                                    $customerDiscount->expires_at = DateHelper::formatAsTo(time() + $productDiscount->period * 86400 * 30);
                                    $customerDiscount->save();
                                }
                            }
                        }
                    }
                }
            }
            if ($invoiceId) {
                InvoiceLog::updateAll(['status_id' => InvoiceLog::STATUS_ID_SUCCESS], ['id' => $invoiceId]);
            }
        }

        return $result;
    }

    public static function addOutgoing($customerId, $productId, $rateId, $typeId, $categoryId, $externalTransactionId, $amount, $comment, $createdAt = null)
    {
        $amount = $amount * -1;
        return self::add($customerId, $productId, $rateId, $typeId, self::ACTION_ID_OUTGOING, null, $categoryId, $externalTransactionId, $amount, $comment, null, null, $createdAt);
    }

    public static function getCategoryList()
    {
        return [
            self::CATEGORY_ID_INCOME => 'Пополнение баланса',
            self::CATEGORY_ID_OUTGOING_TRAFFIC => 'Списание с баланса - трафик/токены',
            self::CATEGORY_ID_OUTGOING_SUBSCRIPTION => 'Списание с баланса - подписка',
            self::CATEGORY_ID_OUTGOING_OTHER => 'Списание с баланса - прочее',
        ];
    }

    public static function getCustomerUrl($customerId)
    {
        return Yii::$app->urlManager->createAbsoluteUrl(['/transaction/index', 'TransactionSearch[customer_id]' => $customerId]);
    }

}
