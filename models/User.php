<?php

namespace app\models;

use app\components\common\AppModel;
use app\components\helpers\ArrayHelper;
use app\components\Logger;
use http\Exception\RuntimeException;
use Yii;
use yii\base\InvalidConfigException;
use yii\web\IdentityInterface;

/**
 * This is the model class for table "user".
 *
 * @property int $id
 * @property int $is_active
 * @property string $phone
 * @property string $email
 * @property string $password_hash
 * @property float $balance
 * @property int $customer_id
 * @property int $created_at
 *
 * @property AccessToken[] $accessTokens
 * @property BalanceChangeLog[] $balanceChangeLogs
 * @property Customer[] $customers
 * @property Detail[] $details
 * @property DiscountList[] $discountLists
 * @property DiscountList[] $discountLists0
 * @property Document[] $documents
 * @property Invoice[] $invoices
 * @property PaymentMethod[] $paymentMethods
 * @property ProductDiscount[] $productDiscounts
 * @property ProductInstance[] $productInstances
 * @property Product[] $products
 * @property Project[] $projects
 * @property PromisedPaymentList[] $promisedPaymentLists
 * @property PromisedPayment[] $promisedPayments
 * @property Rate[] $rates
 * @property Subcription[] $subcriptions
 * @property Transaction[] $transactions
 * @property UserActionLog[] $userActionLogs
 */
class User extends AppModel implements IdentityInterface
{
    public const COOKIE_OWNER_NAME = 'owner_user_id';

    public $password;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'user';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['is_active', 'phone', 'email', 'password_hash', 'balance', 'created_at'], 'required'],
            [['is_active', 'created_at', 'customer_id'], 'integer'],
            [['balance'], 'number'],
            [['phone', 'password'], 'string', 'max' => 45],
            [['email'], 'string', 'max' => 255],
            [['password_hash'], 'string', 'max' => 36],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'is_active' => 'Is Active',
            'phone' => 'Phone',
            'email' => 'Email',
            'password_hash' => 'Password Hash',
            'balance' => 'Balance',
            'created_at' => 'Created At',
        ];
    }

    /**
     * Gets query for [[AccessTokens]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAccessTokens()
    {
        return $this->hasMany(AccessToken::class, ['user_id' => 'id']);
    }

    /**
     * Gets query for [[BalanceChangeLogs]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBalanceChangeLogs()
    {
        return $this->hasMany(BalanceChangeLog::class, ['user_id' => 'id']);
    }

    /**
     * Gets query for [[Customers]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCustomers()
    {
        return $this->hasMany(Customer::class, ['user_id' => 'id']);
    }

    /**
     * Gets query for [[Details]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDetails()
    {
        return $this->hasMany(Detail::class, ['user_id' => 'id']);
    }

    /**
     * Gets query for [[DiscountLists]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDiscountLists()
    {
        return $this->hasMany(DiscountList::class, ['user_id' => 'id']);
    }

    /**
     * Gets query for [[DiscountLists0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDiscountLists0()
    {
        return $this->hasMany(DiscountList::class, ['project_id' => 'id']);
    }

    /**
     * Gets query for [[Documents]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDocuments()
    {
        return $this->hasMany(Document::class, ['user_id' => 'id']);
    }

    /**
     * Gets query for [[Invoices]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getInvoices()
    {
        return $this->hasMany(Invoice::class, ['user_id' => 'id']);
    }

    /**
     * Gets query for [[PaymentMethods]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPaymentMethods()
    {
        return $this->hasMany(PaymentMethod::class, ['user_id' => 'id']);
    }

    /**
     * Gets query for [[ProductDiscounts]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProductDiscounts()
    {
        return $this->hasMany(ProductDiscount::class, ['user_id' => 'id']);
    }

    /**
     * Gets query for [[ProductInstances]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProductInstances()
    {
        return $this->hasMany(ProductInstance::class, ['user_id' => 'id']);
    }

    /**
     * Gets query for [[Products]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProducts()
    {
        return $this->hasMany(Product::class, ['user_id' => 'id']);
    }

    /**
     * Gets query for [[Projects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProjects()
    {
        return $this->hasMany(Project::class, ['user_id' => 'id']);
    }

    /**
     * Gets query for [[PromisedPaymentLists]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPromisedPaymentLists()
    {
        return $this->hasMany(PromisedPaymentList::class, ['user_id' => 'id']);
    }

    /**
     * Gets query for [[PromisedPayments]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPromisedPayments()
    {
        return $this->hasMany(PromisedPayment::class, ['user_id' => 'id']);
    }

    /**
     * Gets query for [[Rates]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRates()
    {
        return $this->hasMany(Rate::class, ['user_id' => 'id']);
    }

    /**
     * Gets query for [[Subcriptions]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubcriptions()
    {
        return $this->hasMany(Subcription::class, ['user_id' => 'id']);
    }

    /**
     * Gets query for [[Transactions]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTransactions()
    {
        return $this->hasMany(Transaction::class, ['user_id' => 'id']);
    }

    /**
     * Gets query for [[UserActionLogs]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUserActionLogs()
    {
        return $this->hasMany(UserActionLog::class, ['user_id' => 'id']);
    }

    public function initAfterRegister()
    {
        $project = new Project();
        $project->user_id = $this->id;
        $project->name = 'Проект 1';
        if (!$project->save()) {
            Logger::logModelErrors($project);
        }
    }

    public static function getCurrentUser()
    {
        $model = self::findOne(Yii::$app->user->id);
        return $model;
    }

    public function register()
    {
        if ($this->getIsNewRecord() == false) {
            throw new RuntimeException('Calling "' . __CLASS__ . '::' . __METHOD__ . '" on existing user');
        }

        $transaction = self::getDb()->beginTransaction();

        $this->is_active = 1;
        $this->balance = 0;

        try {
            if (!$this->save()) {
                $transaction->rollBack();
                return false;
            }

            $transaction->commit();
            $this->initAfterRegister();
            return true;
        } catch (Exception $e) {
            $transaction->rollBack();
            Yii::warning($e->getMessage());
            throw $e;
        }
    }

    public function scenarios()
    {
        $scenarios = parent::scenarios();
        return ArrayHelper::merge($scenarios, [
            'register' => ['phone', 'email', 'password'],
        ]);
    }

    public static function findIdentity($id)
    {
        return self::find()->active()->andWhere(['id' => $id])->one();
    }

    /**
     * @inheritdoc
     */
    public static function findIdentityByAccessToken($token, $type = null)
    {
        $model = AccessToken::findOne(['token' => $token, 'is_active' => 1]);
        $user = null;
        if ($model !== null) {
            $user = User::findOne(['id' => $model->user_id]);
        }
        return $user;
    }

    /**
     * @param $username
     * @return User|null
     * @throws InvalidConfigException
     */
    public static function findByUsername($username)
    {
        return static::find()->active()->andWhere(['email' => $username])->one();
    }

    public function beforeSave($insert)
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }

        if (!empty($this->password)) {
            $this->password_hash = Yii::$app->security->generatePasswordHash($this->password);
        }

        return true;
    }

    public function getId()
    {
        return $this->id;
    }

    public function validateAuthKey($authKey)
    {
        return true;
//        return $this->auth_key === $authKey;
    }

    public function validatePassword($password)
    {
        return Yii::$app->getSecurity()->validatePassword($password, $this->password_hash);
    }

    public function getAuthKey()
    {
        return false;
//        return $this->auth_key;
    }

    public static function find()
    {
        return new UserModelQuery(static::class);
    }


}
