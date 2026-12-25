<?php

namespace app\models;

use app\components\common\AppModel;

/**
 * This is the model class for table "webhook_log".
 *
 * @property int $id
 * @property int $user_id
 * @property int $project_id
 * @property string $url
 * @property string $method
 * @property string|null $request_body
 * @property int|null $response_code
 * @property string|null $response_body
 * @property int $created_at
 *
 * @property Project $project
 */
class WebhookLog extends AppModel
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'webhook_log';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['request_body', 'response_code', 'response_body'], 'default', 'value' => null],
            [['user_id', 'project_id', 'url', 'method', 'created_at'], 'required'],
            [['user_id', 'project_id', 'response_code', 'created_at'], 'integer'],
            [['url', 'request_body', 'response_body'], 'string'],
            [['method'], 'string', 'max' => 100],
            [['project_id'], 'exist', 'skipOnError' => true, 'targetClass' => Project::class, 'targetAttribute' => ['project_id' => 'id']],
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
            'url' => 'Url',
            'method' => 'Method',
            'request_body' => 'Request Body',
            'response_code' => 'Response Code',
            'response_body' => 'Response Body',
            'created_at' => 'Created At',
        ];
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

}
