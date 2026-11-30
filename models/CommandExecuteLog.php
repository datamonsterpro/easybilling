<?php

namespace app\models;

use app\components\common\AppModel;

/**
 * This is the model class for table "command_execute_log".
 *
 * @property int $id
 * @property string $command
 * @property string $params
 * @property int $created_at
 */
class CommandExecuteLog extends AppModel
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'command_execute_log';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['command', 'created_at'], 'required'],
            [['created_at'], 'integer'],
            [['command', 'params'], 'string', 'max' => 100],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'command' => 'Command',
            'params' => 'Params',
            'created_at' => 'Created At',
        ];
    }

}
