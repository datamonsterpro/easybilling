<?php

namespace app\models;

use app\components\common\AppModel;

/**
 * This is the model class for table "promised_payment".
 *
 * @property int $id
 * @property int $user_id
 * @property int $project_id
 * @property int $is_active
 * @property int $name
 * @property int $period
 * @property int $amount_min
 * @property int $amount_max
 * @property int $transaction_min_period
 * @property int $created_at
 *
 * @property Project $project
 * @property User $user
 */
class PromisedPayment extends AppModel
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'promised_payment';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'project_id', 'is_active', 'name', 'period', 'amount_min', 'amount_max', 'created_at', 'transaction_min_period'], 'required'],
            [['user_id', 'project_id', 'is_active', 'period', 'created_at', 'transaction_min_period'], 'integer'],
            [['amount_min', 'amount_max'], 'integer', 'min' => 1, 'max' => 10000000],
            [['name'], 'string', 'max' => 255],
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
            'period' => 'Period',
            'amount_min' => 'Amount Min',
            'amount_max' => 'Amount Max',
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

    public static function getPeriodList()
    {
        return [
            7 => '7 дней',
            14 => '14 дней',
            21 => '21 день',
            30 => '30 дней',
        ];
    }

    public static function getTransactionMinPeriodList()
    {
        return [
            0 => 'Нет ограничений',
            60 => '1 мин',
            60 * 5 => '5 мин',
            60 * 10 => '10 мин',
            60 * 60 => '60 мин',
            60 * 60 * 25 => '24 часа мин',
        ];
    }

}
