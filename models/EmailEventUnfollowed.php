<?php

namespace app\models;

use app\components\common\AppModel;

/**
 * This is the model class for table "email_event_unfollowed".
 *
 * @property int $id
 * @property int $user_id
 * @property int $project_id
 * @property int $customer_id
 * @property int $event_id
 * @property int $created_at
 *
 * @property Customer $customer
 */
class EmailEventUnfollowed extends AppModel
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'email_event_unfollowed';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'project_id', 'customer_id', 'event_id', 'created_at'], 'required'],
            [['user_id', 'project_id', 'customer_id', 'event_id', 'created_at'], 'integer'],
            [['project_id', 'customer_id', 'event_id'], 'unique', 'targetAttribute' => ['project_id', 'customer_id', 'event_id']],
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

    public function getEvent()
    {
        return $this->hasOne(EmailEvent::class, ['id' => 'event_id']);
    }

}
