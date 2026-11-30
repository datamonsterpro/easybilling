<?php

namespace app\models;

use app\components\common\AppModel;
use app\components\helpers\JsonHelper;

/**
 * This is the model class for table "invoice_log".
 *
 * @property int $id
 * @property int $user_id
 * @property int $project_id
 * @property int $customer_id
 * @property int $payment_method_id
 * @property int $payment_type_id
 * @property int $status_id
 * @property float $amount
 * @property string $hash
 * @property string $purpose
 * @property string|null $payment_url
 * @property int $created_at
 */
class InvoiceLog extends AppModel
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'invoice_log';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['payment_url'], 'default', 'value' => null],
            [['user_id', 'project_id', 'customer_id', 'payment_type_id', 'status_id', 'amount', 'hash', 'purpose', 'created_at'], 'required'],
            [['user_id', 'project_id', 'customer_id', 'payment_method_id', 'payment_type_id', 'status_id', 'created_at'], 'integer'],
            [['amount'], 'number'],
            [['purpose', 'payment_url'], 'string'],
            [['hash'], 'string', 'max' => 32],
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
            'payment_method_id' => 'Payment Method ID',
            'payment_type_id' => 'Payment Type ID',
            'status_id' => 'Status ID',
            'amount' => 'Amount',
            'hash' => 'Hash',
            'purpose' => 'Purpose',
            'payment_url' => 'Payment Url',
            'created_at' => 'Created At',
        ];
    }

    const PAYMENT_TYPE_CARD = 1;
    const PAYMENT_TYPE_INVOICE = 2;

    public function getHash()
    {
        $items = [
            $this->customer_id,
            $this->payment_type_id,
            $this->payment_method_id,
            $this->purpose,
            $this->amount
        ];
        return md5(JsonHelper::encode($items));
    }

}
