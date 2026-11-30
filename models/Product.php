<?php

namespace app\models;

use app\components\common\AppModel;
use Yii;

/**
 * This is the model class for table "product".
 *
 * @property int $id
 * @property int $user_id
 * @property int $project_id
 * @property int $is_active
 * @property int $is_default
 * @property int $is_auto_create_instance
 * @property string $name
 * @property string $code
 * @property int $purchase_type
 * @property int $free_period
 * @property float|null $cost
 * @property int $created_at
 *
 * @property DiscountList[] $discountLists
 * @property ProductDiscount[] $productDiscounts
 * @property ProductInstance[] $productInstances
 * @property Project $project
 * @property Rate[] $rates
 * @property Subcription[] $subcriptions
 * @property Transaction[] $transactions
 * @property User $user
 */
class Product extends AppModel
{

    const PURCHASE_TYPE_SUBSCRIPTION = 1;
    const PURCHASE_TYPE_ONE_TIME_PURCHASE = 2;


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'product';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['cost'], 'default', 'value' => null],
            [['user_id', 'project_id', 'is_active', 'is_auto_create_instance', 'name', 'code', 'purchase_type', 'free_period', 'created_at', 'is_default'], 'required'],
            [['user_id', 'project_id', 'is_active', 'is_auto_create_instance', 'purchase_type', 'free_period', 'created_at'], 'integer'],
            [['cost'], 'number'],
            [['name'], 'string', 'max' => 255],
            [['code'], 'string', 'max' => 36],
            [['code'], 'unique'],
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
            'is_active' => 'Активен',
            'is_auto_create_instance' => 'Автоматическое создание экземпляра',
            'name' => 'Название',
            'code' => 'Code',
            'purchase_type' => 'Режим оплаты',
            'free_period' => 'Беслатный период',
            'cost' => 'Разовая стоимость',
            'created_at' => 'Создан',
        ];
    }

    /**
     * Gets query for [[DiscountLists]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDiscountLists()
    {
        return $this->hasMany(DiscountList::class, ['product_id' => 'id']);
    }

    /**
     * Gets query for [[ProductDiscounts]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProductDiscounts()
    {
        return $this->hasMany(ProductDiscount::class, ['product_id' => 'id']);
    }

    /**
     * Gets query for [[ProductInstances]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProductInstances()
    {
        return $this->hasMany(ProductInstance::class, ['product_id' => 'id']);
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
     * Gets query for [[Rates]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRates()
    {
        return $this->hasMany(Rate::class, ['product_id' => 'id']);
    }

    /**
     * Gets query for [[Subcriptions]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubcriptions()
    {
        return $this->hasMany(Subcription::class, ['product_id' => 'id']);
    }

    /**
     * Gets query for [[Transactions]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTransactions()
    {
        return $this->hasMany(Transaction::class, ['product_id' => 'id']);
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

    public static function getFreePeriodList()
    {
        return [
            0 => '0 дней',
            1 => '1 день',
            3 => '3 дня',
            7 => '7 дней',
            14 => '14 дней',
            30 => '30 дней',
        ];
    }

    public static function getPurchaseTypeList()
    {
        return [
            self::PURCHASE_TYPE_SUBSCRIPTION => 'Подписка',
            self::PURCHASE_TYPE_ONE_TIME_PURCHASE => 'Разовая покупка',
        ];
    }

}
