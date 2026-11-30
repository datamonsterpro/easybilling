<?php

namespace app\models;

use app\components\common\AppModel;

/**
 * This is the model class for table "payment_form_method".
 *
 * @property int $id
 * @property int $user_id
 * @property int $project_id
 * @property int $is_active
 * @property int $type_id
 * @property int $order_id
 * @property int $card_payment_method_id
 * @property int $invoice_template_id
 * @property int $payment_amount_min
 * @property string $name
 * @property int $created_at
 *
 * @property CardPaymentMethod $cardPaymentMethod
 * @property DocTemplate $invoiceTemplate
 * @property Project $project
 * @property User $user
 */
class PaymentFormMethod extends AppModel
{

    const TYPE_ID_CARD = 1;
    const TYPE_ID_INVOICE = 2;


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'payment_form_method';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'project_id', 'is_active', 'type_id', 'card_payment_method_id', 'invoice_template_id', 'name', 'created_at', 'order_id', 'payment_amount_min'], 'required'],
            [['user_id', 'project_id', 'is_active', 'type_id', 'card_payment_method_id', 'invoice_template_id', 'created_at', 'order_id', 'payment_amount_min'], 'integer'],
            [['name'], 'string', 'max' => 255],
            [['card_payment_method_id'], 'exist', 'skipOnError' => true, 'targetClass' => CardPaymentMethod::class, 'targetAttribute' => ['card_payment_method_id' => 'id']],
            [['invoice_template_id'], 'exist', 'skipOnError' => true, 'targetClass' => DocTemplate::class, 'targetAttribute' => ['invoice_template_id' => 'id']],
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
            'type_id' => 'Type ID',
            'card_payment_method_id' => 'Card Payment Method ID',
            'invoice_template_id' => 'Invoice Template ID',
            'name' => 'Name',
            'created_at' => 'Created At',
        ];
    }

    /**
     * Gets query for [[CardPaymentMethod]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCardPaymentMethod()
    {
        return $this->hasOne(CardPaymentMethod::class, ['id' => 'card_payment_method_id']);
    }

    /**
     * Gets query for [[InvoiceTemplate]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getInvoiceTemplate()
    {
        return $this->hasOne(DocTemplate::class, ['id' => 'invoice_template_id']);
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

    public static function getTypeList()
    {
        return [
            self::TYPE_ID_CARD => 'Карта',
            self::TYPE_ID_INVOICE => 'Счет'
        ];
    }

}
