<?php

namespace app\models;

use app\components\common\AppModel;
use Yii;

/**
 * This is the model class for table "rate".
 *
 * @property int $id
 * @property int $user_id
 * @property int $project_id
 * @property int $product_id
 * @property int $is_active
 * @property int $is_hidden
 * @property int $is_default
 * @property string $code
 * @property string $name
 * @property float $cost
 * @property int $payment_period
 * @property int $created_at
 *
 * @property Product $product
 * @property Project $project
 * @property Subcription[] $subcriptions
 * @property Transaction[] $transactions
 * @property User $user
 */
class Rate extends AppModel
{


    const PAYMENT_PERIOD_DAILY = 1;
    const PAYMENT_PERIOD_FIRST_DAY_OF_MONTH = 31;


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'rate';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'project_id', 'product_id', 'is_active', 'is_hidden', 'is_default', 'code', 'name', 'cost', 'payment_period', 'created_at'], 'required'],
            [['user_id', 'project_id', 'product_id', 'is_active', 'is_hidden', 'is_default', 'payment_period', 'created_at'], 'integer'],
            [['cost'], 'number'],
            [['code'], 'string', 'max' => 36],
            [['name'], 'string', 'max' => 255],
            [['code'], 'unique'],
            [['product_id'], 'exist', 'skipOnError' => true, 'targetClass' => Product::class, 'targetAttribute' => ['product_id' => 'id']],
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
            'product_id' => 'Product ID',
            'is_active' => 'Is Active',
            'is_hidden' => 'Is Hidden',
            'is_default' => 'Is Default',
            'code' => 'Code',
            'name' => 'Name',
            'cost' => 'Cost',
            'payment_period' => 'Payment Period',
            'created_at' => 'Created At',
        ];
    }

    /**
     * Gets query for [[Product]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProduct()
    {
        return $this->hasOne(Product::class, ['id' => 'product_id']);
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
     * Gets query for [[Subcriptions]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubcriptions()
    {
        return $this->hasMany(Subcription::class, ['rate_id' => 'id']);
    }

    /**
     * Gets query for [[Transactions]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTransactions()
    {
        return $this->hasMany(Transaction::class, ['rate_id' => 'id']);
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

    public static function getPaymentPeriodList()
    {
        return [
            self::PAYMENT_PERIOD_DAILY => 'Каждый день',
//            30 => 'Последнее число месяца',
            self::PAYMENT_PERIOD_FIRST_DAY_OF_MONTH => 'Первое число месяца',
        ];
    }

}
