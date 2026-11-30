<?php

namespace app\models;

use app\components\common\AppModel;
use Yii;

/**
 * This is the model class for table "subscription_change_log".
 *
 * @property int $id
 * @property int $user_id
 * @property int $project_id
 * @property int $customer_id
 * @property int $action_id
 * @property int $product_id
 * @property int $product_instance_id
 * @property int $rate_id
 * @property int $created_at
 *
 * @property Customer $customer
 */
class SubscriptionChangeLog extends AppModel
{

    const ACTION_ID_CHANGE = 1;
    const ACTION_ID_DELETE = 2;


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'subscription_change_log';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'project_id', 'customer_id', 'action_id', 'product_id', 'product_instance_id', 'rate_id', 'created_at'], 'required'],
            [['user_id', 'project_id', 'customer_id', 'action_id', 'product_id', 'product_instance_id', 'rate_id', 'created_at'], 'integer'],
            [['customer_id'], 'exist', 'skipOnError' => true, 'targetClass' => Customer::class, 'targetAttribute' => ['customer_id' => 'id']],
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
            'action_id' => 'Action ID',
            'product_id' => 'Product ID',
            'product_instance_id' => 'Product Instance ID',
            'rate_id' => 'Rate ID',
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

}
