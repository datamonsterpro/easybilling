<?php

namespace app\models;

use app\components\ArrayHelper;
use app\components\common\AppModel;

/**
 * This is the model class for table "email_event".
 *
 * @property int $id
 * @property int $user_id
 * @property int $project_id
 * @property int $event_id
 * @property int $is_active
 * @property string $title
 * @property string $body
 * @property string $name
 * @property string $test_customers_id
 * @property int $day
 * @property int $hour
 * @property string $webhook_url
 * @property int $created_at
 * @property int $limit
 * @property int|null $last_process_at
 *
 * @property Project $project
 */
class EmailEvent extends AppModel
{

    const EVENT_REGISTER = 1;
    const EVENT_BALANCE_IS_OVER = 2;
    const EVENT_BALANCE_REPLENISHED = 3;
    const EVENT_NOTIFICATION_OF_A_DEBIT_FROM_BALANCE = 4;

    const EVENT_DATETIME_TEMPLATE_LAST_DAY = 100;
    const EVENT_DATETIME_TEMPLATE_NOW = 200;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'email_event';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['last_process_at'], 'default', 'value' => null],
            [['user_id', 'project_id', 'event_id', 'title', 'body', 'day', 'hour', 'webhook_url', 'created_at', 'limit', 'is_active'], 'required'],
            [['user_id', 'project_id', 'event_id', 'day', 'hour', 'created_at', 'last_process_at', 'limit', 'is_active'], 'integer'],
            [['body', 'webhook_url'], 'string'],
            [['title', 'test_customers_id'], 'string', 'max' => 255],
            [['name'], 'string', 'max' => 100],
            [['webhook_url'], 'url'],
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
            'event_id' => 'Event ID',
            'title' => 'Title',
            'body' => 'Body',
            'day' => 'Day',
            'hour' => 'Hour',
            'webhook_url' => 'Webhook Url',
            'created_at' => 'Created At',
            'limit' => 'Ограчение выборки для тестов',
            'last_process_at' => 'Last Process At',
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


    public static function getEventList()
    {
        return [
            self::EVENT_REGISTER => 'Регистрация',
            self::EVENT_BALANCE_IS_OVER => 'Баланс закончился',
            self::EVENT_BALANCE_REPLENISHED => 'Баланс пополнен',
            self::EVENT_NOTIFICATION_OF_A_DEBIT_FROM_BALANCE => 'Предупреждение о списании средств',
        ];
    }

    public static function getMacrosList()
    {
        return [
            '{{balance}}' => 'Баланс',
            '{{rate_cost}}' => 'Стоимость тарифа',
            '{{yyyy}}' => 'Год',
            '{{mm}}' => 'Месяц',
            '{{dd}}' => 'День',
        ];
    }

    public static function getHourList()
    {
        return [
            self::EVENT_DATETIME_TEMPLATE_NOW => 'По факту наступления события',
            0 => '00:00',
            1 => '01:00',
            2 => '02:00',
            3 => '03:00',
            4 => '04:00',
            5 => '05:00',
            6 => '06:00',
            7 => '07:00',
            8 => '08:00',
            9 => '09:00',
            10 => '10:00',
            11 => '11:00',
            12 => '12:00',
            13 => '13:00',
            14 => '14:00',
            15 => '15:00',
            16 => '16:00',
            17 => '17:00',
            18 => '18:00',
            19 => '19:00',
            20 => '20:00',
            21 => '21:00',
            22 => '22:00',
            23 => '23:00',
        ];
    }

    public static function getDayList()
    {
        return [
            self::EVENT_DATETIME_TEMPLATE_LAST_DAY => 'Последний день месяца',
            self::EVENT_DATETIME_TEMPLATE_NOW => 'В день наступления события',
            1 => '1',
            2 => '2',
            3 => '3',
            4 => '4',
            5 => '5',
            6 => '6',
            7 => '7',
            8 => '8',
            9 => '9',
            10 => '10',
            11 => '11',
            12 => '12',
            13 => '13',
            14 => '14',
            15 => '15',
            16 => '16',
            17 => '17',
            18 => '18',
            19 => '19',
            20 => '20',
            21 => '21',
            22 => '22',
            23 => '23',
            24 => '24',
            25 => '25',
            26 => '26',
            27 => '27',
            28 => '28',
            29 => '29',
            30 => '30',
            31 => '31',
        ];
    }

    public function getTestCustomersIdArray()
    {
        $result = [];
        if ($this->test_customers_id) {
            $result = ArrayHelper::safeExplode($this->test_customers_id, ',');
        }
        return $result;
    }

    public static function getLimitList()
    {
        return [
            0 => 'Нет',
            1 => '1',
            5 => '5',
            10 => '10',
            50 => '50',
            100 => '100',
        ];
    }


}
