<?php

namespace app\models;

use app\components\common\AppModel;

/**
 * This is the model class for table "click".
 *
 * @property int $id
 * @property int $user_id
 * @property int $project_id
 * @property int $customer_id
 * @property string $domain
 * @property string|null $path
 * @property string|null $params
 * @property string|null $module
 * @property string|null $controller
 * @property string|null $action
 * @property int $day_created_at
 * @property int $month_created_at
 * @property int $year_created_at
 * @property int $created_at
 *
 * @property Customer $customer
 */
class Click extends AppModel
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'click';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['path', 'params', 'module', 'controller', 'action'], 'default', 'value' => null],
            [['user_id', 'project_id', 'customer_id', 'domain', 'day_created_at', 'month_created_at', 'year_created_at', 'created_at'], 'required'],
            [['user_id', 'project_id', 'customer_id', 'day_created_at', 'month_created_at', 'year_created_at', 'created_at'], 'integer'],
            [['domain', 'params', 'module', 'controller', 'action'], 'string', 'max' => 50],
            [['path'], 'string', 'max' => 100],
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
            'domain' => 'Domain',
            'path' => 'Path',
            'params' => 'Params',
            'module' => 'Module',
            'controller' => 'Controller',
            'action' => 'Action',
            'day_created_at' => 'Day Created At',
            'month_created_at' => 'Month Created At',
            'year_created_at' => 'Year Created At',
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

}
