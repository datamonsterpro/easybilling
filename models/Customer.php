<?php

namespace app\models;

use app\components\common\AppModel;
use OpenApi\Attributes as OA;

/**
 * This is the model class for table "customer".
 *
 * @property int $id
 * @property int $user_id
 * @property int $project_id
 * @property int|null $external_id
 * @property string|null $contract_id
 * @property int $check_access_type_id
 * @property int $is_active
 * @property string|null $email
 * @property string|null $phone
 * @property int|null $tg_id
 * @property string|null $tg_username
 * @property int|null $max_id
 * @property string|null $max_username
 * @property float $balance
 * @property string $hash
 * @property int|null $day_created_at
 * @property int|null $week_created_at
 * @property int|null $month_created_at
 * @property int|null $year_created_at
 * @property int|null $last_visit_at
 * @property int|null $last_payment_at
 * @property int $created_at
 *
 * @property DiscountList[] $discountLists
 * @property Invoice[] $invoices
 * @property ProductInstance[] $productInstances
 * @property PromisedPaymentList[] $promisedPaymentLists
 * @property Subscription[] $subscriptions
 * @property Transaction[] $transactions
 */
#[OA\Schema(
    schema: 'Customer',
    description: 'Модель клиента',
    required: ['email', 'phone'],
    properties: [
        new OA\Property(property: 'email', type: 'string', format: 'email', example: 'ivan@example.com'),
        new OA\Property(property: 'phone', type: 'string', format: 'phone', example: '79990000001'),
    ]
)]
class Customer extends AppModel
{

    const CHECK_ACCESS_TYPE_DEFAULT = 1;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'customer';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['external_id', 'contract_id', 'email', 'phone', 'tg_id', 'tg_username', 'max_id', 'max_username', 'day_created_at', 'week_created_at', 'month_created_at', 'year_created_at', 'last_visit_at', 'last_payment_at'], 'default', 'value' => null],
            [['user_id', 'project_id', 'check_access_type_id', 'is_active', 'balance', 'hash', 'created_at'], 'required'],
            [['user_id', 'project_id', 'external_id', 'check_access_type_id', 'is_active', 'tg_id', 'max_id', 'day_created_at', 'week_created_at', 'month_created_at', 'year_created_at', 'last_visit_at', 'last_payment_at', 'created_at'], 'integer'],
            [['balance'], 'number'],
            [['contract_id'], 'string', 'max' => 255],
            [['email', 'phone'], 'string', 'max' => 45],
            [['tg_username', 'max_username'], 'string', 'max' => 100],
            [['hash'], 'string', 'max' => 36],
            [['project_id', 'email'], 'unique', 'targetAttribute' => ['project_id', 'email']],
            [['project_id', 'phone'], 'unique', 'targetAttribute' => ['project_id', 'phone']],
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
            'external_id' => 'External ID',
            'contract_id' => 'Contract ID',
            'check_access_type_id' => 'Check Access Type ID',
            'is_active' => 'Is Active',
            'email' => 'Email',
            'phone' => 'Phone',
            'tg_id' => 'Tg ID',
            'tg_username' => 'Tg Username',
            'max_id' => 'Max ID',
            'max_username' => 'Max Username',
            'balance' => 'Balance',
            'hash' => 'Hash',
            'day_created_at' => 'Day Created At',
            'week_created_at' => 'Week Created At',
            'month_created_at' => 'Month Created At',
            'year_created_at' => 'Year Created At',
            'last_visit_at' => 'Last Visit At',
            'last_payment_at' => 'Last Payment At',
            'created_at' => 'Created At',
        ];
    }

    /**
     * Gets query for [[DiscountLists]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDiscountLists()
    {
        return $this->hasMany(DiscountList::class, ['customer_id' => 'id']);
    }

    /**
     * Gets query for [[Invoices]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getInvoices()
    {
        return $this->hasMany(Invoice::class, ['customer_id' => 'id']);
    }

    /**
     * Gets query for [[ProductInstances]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProductInstances()
    {
        return $this->hasMany(ProductInstance::class, ['customer_id' => 'id']);
    }

    /**
     * Gets query for [[PromisedPaymentLists]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPromisedPaymentLists()
    {
        return $this->hasMany(PromisedPaymentList::class, ['customer_id' => 'id']);
    }

    /**
     * Gets query for [[Subscriptions]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubscriptions()
    {
        return $this->hasMany(Subscription::class, ['customer_id' => 'id']);
    }

    /**
     * Gets query for [[Transactions]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTransactions()
    {
        return $this->hasMany(Transaction::class, ['customer_id' => 'id']);
    }

    public static function getTransactionsUrl($customerId)
    {
        return '/transaction/index?TransactionSearch[id]=&TransactionSearch[customer_id]=' . $customerId;
    }

}
