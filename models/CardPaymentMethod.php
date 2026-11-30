<?php

namespace app\models;

use app\components\common\AppModel;

/**
 * This is the model class for table "card_payment_method".
 *
 * @property int $id
 * @property int $user_id
 * @property int $project_id
 * @property int $is_active
 * @property int $service_id
 * @property string $shop_id
 * @property string $token
 * @property string $name
 * @property string $currency
 * @property string $redirect_url
 * @property int $created_at
 */
class CardPaymentMethod extends AppModel
{

    const SERVICE_YOOKASSA = 1;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'card_payment_method';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'project_id', 'is_active', 'service_id', 'shop_id', 'token', 'name', 'currency', 'redirect_url', 'created_at'], 'required'],
            [['user_id', 'project_id', 'is_active', 'service_id', 'created_at'], 'integer'],
            [['shop_id'], 'string', 'max' => 50],
            [['token', 'name', 'redirect_url'], 'string', 'max' => 255],
            [['currency'], 'string', 'max' => 3],
            [['redirect_url'], 'url'],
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
            'service_id' => 'Service ID',
            'shop_id' => 'Shop ID',
            'token' => 'Token',
            'name' => 'Name',
            'currency' => 'Currency',
            'redirect_url' => 'Redirect Url',
            'created_at' => 'Created At',
        ];
    }


    public static function getCurrencyList()
    {
        return [
            'RUB' => 'RUB',
            'USD' => 'USD',
            'EUR' => 'EUR',
        ];
    }

    public static function getServiceList()
    {
        return [
            self::SERVICE_YOOKASSA => 'Yoomoney / Yookassa'
        ];
    }



}
