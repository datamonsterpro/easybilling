<?php

namespace app\models;

use app\components\common\AppModel;

/**
 * This is the model class for table "customer_promised_payment".
 *
 * @property int $id
 * @property int $user_id
 * @property int $project_id
 * @property int $customer_id
 * @property int $status_id
 * @property float $amount
 * @property int $expires_at
 * @property int $created_at
 * @property int $closed_at
 *
 * @property Customer $customer
 * @property Project $project
 * @property User $user
 */
class CustomerPromisedPayment extends AppModel
{

    const STATUS_ID_DEBITED = 100;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'customer_promised_payment';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'project_id', 'customer_id', 'status_id', 'amount', 'expires_at', 'created_at'], 'required'],
            [['user_id', 'project_id', 'customer_id', 'status_id', 'expires_at', 'created_at', 'closed_at'], 'integer'],
            [['amount'], 'number'],
            [['customer_id'], 'exist', 'skipOnError' => true, 'targetClass' => Customer::class, 'targetAttribute' => ['customer_id' => 'id']],
            [['project_id'], 'exist', 'skipOnError' => true, 'targetClass' => Project::class, 'targetAttribute' => ['project_id' => 'id']],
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
            'status_id' => 'Status ID',
            'amount' => 'Amount',
            'expires_at' => 'Expires At',
            'created_at' => 'Created At',
            'closed_at' => 'Closed At',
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
     * Gets query for [[Project]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProject()
    {
        return $this->hasOne(Project::class, ['id' => 'project_id']);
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

    public static function getStatusList()
    {
        $map = self::getStatusList();
        $map[self::STATUS_ID_DEBITED] = 'Платеж списан';
        return $map;
    }

}
