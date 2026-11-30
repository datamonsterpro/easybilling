<?php

namespace app\models;

use app\components\common\AppModel;

/**
 * This is the model class for table "event_queue".
 *
 * @property int $id
 * @property int $user_id
 * @property int $project_id
 * @property int $customer_id
 * @property int $event_id
 * @property int $status_id
 * @property int $created_at
 *
 * @property Customer $customer
 */
class EventQueue extends AppModel
{

    const EVENT_REGISTER = 1;
    const EVENT_BALANCE_IS_OVER = 2;
    const EVENT_BALANCE_REPLENISHED = 3;
    const EVENT_NOTIFICATION_OF_A_DEBIT_FROM_BALANCE = 4;



    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'event_queue';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'project_id', 'customer_id', 'event_id', 'status_id', 'created_at'], 'required'],
            [['user_id', 'project_id', 'customer_id', 'event_id', 'status_id', 'created_at'], 'integer'],
            [['event_id'], 'in', 'range' => array_keys(self::getEventList())],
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
            'event_id' => 'Event ID',
            'status_id' => 'Status ID',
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

    public static function getEventList()
    {
        return [
            self::EVENT_REGISTER => 'Регистрация',
            self::EVENT_BALANCE_IS_OVER => 'Баланс закончился',
            self::EVENT_BALANCE_REPLENISHED => 'Баланс пополнен',
            self::EVENT_NOTIFICATION_OF_A_DEBIT_FROM_BALANCE => 'Предупреждение о списании средств',
        ];
    }

    public static function add($customerId, $eventId)
    {
        $result = null;
        $customer = Customer::findOne($customerId);
        if ($customer) {
            $model = new self();
            $model->user_id = $customer->user_id;
            $model->project_id = $customer->project_id;
            $model->event_id = $eventId;
            $model->customer_id = $customerId;
            $model->status_id = self::STATUS_ID_NEW;
            $result = $model->save();
        }
        return $result;
    }

}
