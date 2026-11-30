<?php

namespace app\models;

use app\components\common\AppModel;

/**
 * This is the model class for table "product_discount".
 *
 * @property int $id
 * @property int $user_id
 * @property int $project_id
 * @property int $product_id
 * @property int $is_active
 * @property int $period
 * @property int $discount
 * @property int $created_at
 *
 * @property Product $product
 * @property Project $project
 * @property User $user
 */
class ProductDiscount extends AppModel
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'product_discount';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'project_id', 'product_id', 'is_active', 'period', 'discount', 'created_at'], 'required'],
            [['user_id', 'project_id', 'product_id', 'is_active', 'period', 'discount', 'created_at'], 'integer'],
            [['project_id', 'product_id', 'period'], 'unique', 'targetAttribute' => ['project_id', 'product_id', 'period'], 'message' => 'Скидка на такой период уже есть'],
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
            'period' => 'Period',
            'discount' => 'Discount',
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
            3 => '3 мес',
            6 => '6 мес',
            12 => '12 мес',
            24 => '24 мес',
        ];
    }

    public static function getDiscountList()
    {
        return [
            5 => '5%',
            10 => '10%',
            15 => '15%',
            20 => '20%',
            25 => '25%',
            30 => '30%',
            35 => '35%',
            40 => '40%',
            45 => '45%',
            50 => '50%',
        ];
    }

}
