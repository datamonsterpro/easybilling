<?php

namespace app\models;

use app\components\common\AppModel;
use Yii;

/**
 * This is the model class for table "customer_discount".
 *
 * @property int $id
 * @property int $user_id
 * @property int $project_id
 * @property int $customer_id
 * @property int $product_id
 * @property int $rate_id
 * @property int $discount_percent
 * @property int $discount_amount
 * @property int $expires_at
 * @property int $created_at
 *
 * @property Customer $customer
 * @property Product $product
 * @property User $project
 * @property Rate $rate
 * @property User $user
 */
class CustomerDiscount extends AppModel
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'customer_discount';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'project_id', 'customer_id', 'product_id', 'rate_id', 'discount_percent', 'discount_amount', 'expires_at', 'created_at'], 'required'],
            [['user_id', 'project_id', 'customer_id', 'product_id', 'rate_id', 'discount_percent', 'discount_amount', 'expires_at', 'created_at'], 'integer'],
            [['discount_percent'], 'integer', 'min' => 1, 'max' => 100],
            [['discount_amount'], 'integer', 'min' => 1, 'max' => 1000000],
            [['expires_at'], 'integer', 'min' => time() + 3600, 'max' => time() + 86400 * 365 * 5],
            [['customer_id'], 'exist', 'skipOnError' => true, 'targetClass' => Customer::class, 'targetAttribute' => ['customer_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
            [['project_id'], 'exist', 'skipOnError' => true, 'targetClass' => Project::class, 'targetAttribute' => ['project_id' => 'id']],
            [['product_id'], 'exist', 'skipOnError' => true, 'targetClass' => Product::class, 'targetAttribute' => ['product_id' => 'id']],
            [['rate_id'], 'exist', 'skipOnError' => true, 'targetClass' => Rate::class, 'targetAttribute' => ['rate_id' => 'id']],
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
            'product_id' => 'Product ID',
            'rate_id' => 'Rate ID',
            'discount_percent' => 'Discount Percent',
            'discount_amount' => 'Discount Amount',
            'expires_at' => 'Expires At',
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
        return $this->hasOne(User::class, ['id' => 'project_id']);
    }

    /**
     * Gets query for [[Rate]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRate()
    {
        return $this->hasOne(Rate::class, ['id' => 'rate_id']);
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
