<?php

namespace app\models;

use app\components\common\AppModel;
use app\components\helpers\AppHelper;
use app\components\helpers\HashHelper;
use Yii;

/**
 * This is the model class for table "doc".
 *
 * @property int $id
 * @property int $user_id
 * @property int $project_id
 * @property int $doc_template_id
 * @property string $params
 * @property string $hash
 * @property int $view_count
 * @property int $created_at
 */
class Doc extends AppModel
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'doc';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'project_id', 'doc_template_id', 'params', 'hash', 'view_count', 'created_at'], 'required'],
            [['user_id', 'project_id', 'doc_template_id', 'view_count', 'created_at'], 'integer'],
            [['params'], 'string'],
            [['hash'], 'string', 'max' => 36],
            [['hash'], 'unique'],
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
            'doc_template_id' => 'Doc Template ID',
            'params' => 'Params',
            'hash' => 'Hash',
            'view_count' => 'View Count',
            'created_at' => 'Created At',
        ];
    }

    public function beforeValidate()
    {
        if (!$this->hash) {
            $this->hash = HashHelper::getUuid4Hash();
        }
        return parent::beforeValidate();
    }

    public function getPublicUrl()
    {
        return trim(AppHelper::getFrontHost(), '/') . '/doc/' . $this->hash . '.pdf';
    }

}
