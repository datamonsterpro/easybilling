<?php

namespace app\models;

use app\components\common\AppModel;
use app\components\helpers\HashHelper;

/**
 * This is the model class for table "access_token".
 *
 * @property int $id
 * @property int $user_id
 * @property int $project_id
 * @property int $is_active
 * @property string $name
 * @property string $token
 * @property int $created_at
 *
 * @property Project $project
 * @property User $user
 */
class AccessToken extends AppModel
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'access_token';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'project_id', 'is_active', 'name', 'token', 'created_at'], 'required'],
            [['user_id', 'project_id', 'is_active', 'created_at'], 'integer'],
            [['name'], 'string', 'max' => 255],
            [['token'], 'string', 'max' => 36],
            [['token'], 'unique'],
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
            'is_active' => 'Is Active',
            'name' => 'Name',
            'token' => 'Token',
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

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }


}
