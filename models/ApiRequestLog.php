<?php

namespace app\models;

use app\components\common\AppModel;

/**
 * This is the model class for table "api_request_log".
 *
 * @property int $id
 * @property int $user_id
 * @property int $project_id
 * @property int|null $customer_id
 * @property string $ip
 * @property string $headers
 * @property string $url
 * @property string|null $body
 * @property int $http_code
 * @property float $duration
 * @property int $created_at
 */
class ApiRequestLog extends AppModel
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'api_request_log';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['customer_id', 'body'], 'default', 'value' => null],
            [['user_id', 'project_id', 'ip', 'headers', 'url', 'http_code', 'duration', 'created_at'], 'required'],
            [['user_id', 'project_id', 'customer_id', 'http_code', 'created_at'], 'integer'],
            [['headers', 'url', 'body'], 'string'],
            [['duration'], 'number'],
            [['ip'], 'string', 'max' => 45],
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
            'ip' => 'Ip',
            'headers' => 'Headers',
            'url' => 'Url',
            'body' => 'Body',
            'http_code' => 'Http Code',
            'duration' => 'Duration',
            'created_at' => 'Created At',
        ];
    }

}
