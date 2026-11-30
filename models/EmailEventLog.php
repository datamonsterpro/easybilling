<?php

namespace app\models;

use app\components\common\AppModel;

/**
 * This is the model class for table "email_event_log".
 *
 * @property int $id
 * @property int $user_id
 * @property int $project_id
 * @property int $customer_id
 * @property int $email_event_id
 * @property int $event_id
 * @property string $to_email
 * @property string $title
 * @property string $body
 * @property string $webhook_url
 * @property int $status_id
 * @property string|null $request_body
 * @property int|null $http_code
 * @property string|null $http_error
 * @property string|null $response_body
 * @property string|null $external_task_id
 * @property int $created_at
 * @property int $day_created_at
 * @property int|null $processed_at
 *
 * @property EmailEvent $emailEvent
 */
class EmailEventLog extends AppModel
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'email_event_log';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['request_body', 'http_code', 'http_error', 'response_body', 'external_task_id', 'processed_at'], 'default', 'value' => null],
            [['user_id', 'project_id', 'customer_id', 'email_event_id', 'event_id', 'to_email', 'title', 'body', 'webhook_url', 'status_id', 'created_at', 'day_created_at'], 'required'],
            [['user_id', 'project_id', 'customer_id', 'email_event_id', 'event_id', 'status_id', 'http_code', 'created_at', 'day_created_at', 'processed_at'], 'integer'],
            [['body', 'webhook_url', 'request_body', 'http_error', 'response_body'], 'string'],
            [['to_email', 'title'], 'string', 'max' => 255],
            [['external_task_id'], 'string', 'max' => 100],
            [['email_event_id'], 'exist', 'skipOnError' => true, 'targetClass' => EmailEvent::class, 'targetAttribute' => ['email_event_id' => 'id']],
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
            'email_event_id' => 'Email Event ID',
            'event_id' => 'Event ID',
            'to_email' => 'To Email',
            'title' => 'Title',
            'body' => 'Body',
            'webhook_url' => 'Webhook Url',
            'status_id' => 'Status ID',
            'request_body' => 'Request Body',
            'http_code' => 'Http Code',
            'http_error' => 'Http Error',
            'response_body' => 'Response Body',
            'external_task_id' => 'External Task ID',
            'created_at' => 'Created At',
            'day_created_at' => 'Day Created At',
            'processed_at' => 'Processed At',
        ];
    }

    /**
     * Gets query for [[EmailEvent]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEmailEvent()
    {
        return $this->hasOne(EmailEvent::class, ['id' => 'email_event_id']);
    }

}
