<?php

namespace app\models;

use app\components\common\AppModel;
use app\components\helpers\JsonHelper;

/**
 * This is the model class for table "duplicate_check".
 *
 * @property int $id
 * @property int $user_id
 * @property int $project_id
 * @property string $hash
 * @property string $content
 * @property int $created_at
 *
 * @property Project $project
 */
class DuplicateCheck extends AppModel
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'duplicate_check';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'project_id', 'hash', 'content', 'created_at'], 'required'],
            [['user_id', 'project_id', 'created_at'], 'integer'],
            [['content'], 'string'],
            [['hash'], 'string', 'max' => 32],
            [['project_id', 'hash'], 'unique', 'targetAttribute' => ['project_id', 'hash']],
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
            'hash' => 'Hash',
            'content' => 'Content',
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

    public static function getHash($data)
    {
        if (is_array($data)) {
            $result = md5(JsonHelper::encode($data));
        } else {
            $result = md5($data);
        }
        return $result;
    }

}
