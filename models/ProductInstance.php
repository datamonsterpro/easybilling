<?php

namespace app\models;

use app\components\common\AppModel;

/**
 * This is the model class for table "product_instance".
 *
 * @property int $id
 * @property int $user_id
 * @property int $project_id
 * @property int $product_id
 * @property int $customer_id
 * @property int $is_auto_created
 * @property int|null $external_id
 * @property string|null $code
 * @property string|null $name
 * @property string|null $description
 * @property int $created_at
 *
 * @property Customer $customer
 * @property Product $product
 * @property Project $project
 * @property Subscription[] $subscriptions
 * @property User $user
 */
class ProductInstance extends AppModel
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'product_instance';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['external_id', 'code', 'name', 'description'], 'default', 'value' => null],
            [['user_id', 'project_id', 'product_id', 'customer_id', 'is_auto_created', 'created_at'], 'required'],
            [['user_id', 'project_id', 'product_id', 'customer_id', 'is_auto_created', 'external_id', 'created_at'], 'integer'],
            [['code'], 'string', 'max' => 100],
            [['name', 'description'], 'string', 'max' => 255],
            [['product_id', 'external_id'], 'unique', 'targetAttribute' => ['product_id', 'external_id']],
            [['customer_id'], 'exist', 'skipOnError' => true, 'targetClass' => Customer::class, 'targetAttribute' => ['customer_id' => 'id']],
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
            'customer_id' => 'Customer ID',
            'is_auto_created' => 'Is Auto Created',
            'external_id' => 'External ID',
            'code' => 'Code',
            'name' => 'Name',
            'description' => 'Description',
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
        return $this->hasOne(Project::class, ['id' => 'project_id']);
    }

    /**
     * Gets query for [[Subscriptions]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubscriptions()
    {
        return $this->hasMany(Subscription::class, ['product_instance_id' => 'id']);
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
