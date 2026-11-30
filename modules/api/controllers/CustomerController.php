<?php

namespace app\modules\api\controllers;

use app\components\ArrayHelper;
use app\components\helpers\CurrencyHelper;
use app\components\helpers\HashHelper;
use app\components\helpers\JsonHelper;
use app\components\helpers\TextHelper;
use app\models\Customer;
use app\models\EventQueue;
use app\models\Product;
use app\models\ProductInstance;
use app\models\Subscription;
use app\models\Transaction;
use app\modules\api\components\ApiController;
use Yii;
use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'Easybilling API',
)]
#[OA\Server(
    url: 'https://api.easybilling.pro/',
    description: 'Production сервер'
)]
#[OA\Tag(
    name: 'Клиенты',
    description: 'Создание и изменение'
)]
class CustomerController extends ApiController
{

    public function actionIndex()
    {
        if (Yii::$app->request->isPost) {
            $this->create();
        }
        if (Yii::$app->request->isGet) {
            $this->getInfo();
        }
//        if (Yii::$app->request->isPut) {
//
//        }
//        if (Yii::$app->request->isDelete) {
//
//        }
    }

    #[OA\Post(
        path: '/customer/create-batch',
        summary: 'Создать массив клиентов',
        tags: ['Клиенты'],
        parameters: [
            new OA\Parameter(
                name: 'customers',
                in: 'query',
                description: 'customers',
                required: true,
                schema: new OA\Schema(type: 'json', example: '[{"email":"customer3@example.com","phone":"79990000003","external_id":"200","contract_id":"200","created_at":1756546901}]')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Успешный ответ',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'customers', type: 'json'),
                    ]
                )
            ),
            new OA\Response(response: 401, description: 'Не авторизован'),
        ],
        security: [['bearerAuth' => []]]
    )]
    public function actionCreateBatch()
    {
        $customers = Yii::$app->request->getBodyParam('customers');

        if (!$customers) {
            $this->apiResponse->setError('Массив customers пустой');
            return;
        }

        $maxCount = 100;
        if (count($customers) > $maxCount) {
            $this->apiResponse->setError('Максимальное число кастомеров в одном запросе - ' . $maxCount);
            return;
        }

        $rows = [];


        $emails = ArrayHelper::getColumn($customers, 'email');
        $existsEmails = Customer::find()
            ->select(['email'])
            ->where(
                [
                    'email' => $emails,
                    'project_id' => $this->projectId
                ]
            )
            ->asArray()
            ->column();

        $changeBalanceList = [];
        $changeRateList = [];
        $productList = [];


        foreach ($customers as $customer) {
            $email = ArrayHelper::getValue($customer, 'email');

            if (!$email) {
                $this->apiResponse->setError('Не передан email: ' . JsonHelper::encode($customer));
                return;
            }

            if (!in_array($email, $existsEmails)) {
                $createdAt = ArrayHelper::getValue($customer, 'created_at');
                $balance = (float)ArrayHelper::getValue($customer, 'balance', 0);
                $productId = (float)ArrayHelper::getValue($customer, 'product_id', 0);
                $rateId = (float)ArrayHelper::getValue($customer, 'rate_id', 0);
                $email = ArrayHelper::getValue($customer, 'email');
                if (!$createdAt) {
                    $createdAt = time();
                }
                $row = [
                    'user_id' => $this->userId,
                    'project_id' => $this->projectId,
                    'is_active' => 1,
                    'balance' => $balance,
                    'hash' => HashHelper::getUuid4Hash(),
                    'email' => $email,
                    'phone' => ArrayHelper::getValue($customer, 'phone'),
                    'external_id' => ArrayHelper::getValue($customer, 'external_id'),
                    'contract_id' => ArrayHelper::getValue($customer, 'contract_id'),
                    'created_at' => $createdAt ? (int)$createdAt : null,
                    'check_access_type_id' => Customer::CHECK_ACCESS_TYPE_DEFAULT
                ];

                if (!isset($productList[$productId])) {
                    $product = Product::findOne(['id' => $productId, 'project_id' => $this->projectId]);

                    if (!$product) {
                        $this->apiResponse->setError('Продукт не найден, id = ' . $productId);
                        return;
                    } else {
                        $productList[$productId] = $product;
                    }
                }

                $changeRateList[$email] = [
                    'rate_id' => $rateId,
                    'product_id' => $productId,
                ];

                if ($balance) {
                    $changeBalanceList[$email] = $balance;
                }
                $rows[] = $row;
            }
        }

        $columns = [
            'user_id',
            'project_id',
            'is_active',
            'balance',
            'hash',
            'email',
            'phone',
            'external_id',
            'contract_id',
            'created_at',
            'check_access_type_id'
        ];

        if ($rows) {
            Yii::$app->db->createCommand()
                ->batchInsert(Customer::tableName(), $columns, $rows)
                ->execute();
        }

        $customers = Customer::find()
            ->select(['id', 'external_id', 'contract_id', 'email'])
            ->where(
                [
                    'email' => $emails,
                    'project_id' => $this->projectId
                ]
            )
            ->asArray()
            ->all();

        foreach ($customers as $customer) {
            if (isset($changeBalanceList[$customer['email']])) {
                $customerId = $customer['id'];
                $typeId = Transaction::TYPE_ID_CORRECTION;
                $paymentTypeId = Transaction::PAYMENT_TYPE_ID_SYSTEM;
                $externalTransactionId = HashHelper::getUuid4Hash();
                $amount = $changeBalanceList[$customer['email']];
                $comment = 'Перенос баланса на новый биллинг';
                $res = Transaction::addIncome($customerId, $typeId, $paymentTypeId, $externalTransactionId, $amount, $comment, null, null, null, null, null, null);
                if (!$res) {
                    $this->apiResponse->setError('Не удалось создать транзакцию для кастомера ' . $customer['email']);
                    return;
                }
            }

            if (isset($changeRateList[$customer['email']])) {
                $customerId = $customer['id'];
                $rateId = $changeRateList[$customer['email']]['rate_id'];
                $productId = $changeRateList[$customer['email']]['product_id'];
                $product = $productList[$productId];

                $exists = Subscription::find()
                    ->where([
                        'customer_id' => $customerId,
                        'product_id' => $productId,
                        'rate_id' => $rateId,
                    ])
                    ->exists();

                if (!$exists) {
                    $skipTransactionRemainingDays = true;

                    $productInstanceId = null;
                    if ($product->is_auto_create_instance) {
                        $productInstance = ProductInstance::find()->where(
                            [
                                'product_id' => $productId,
                                'customer_id' => $customerId,
                            ]
                        )->one();

                        if (!$productInstance) {
                            $externalId = (int)ProductInstance::find()
                                ->select('id')
                                ->limit(1)
                                ->orderBy('id DESC')
                                ->scalar();

                            if (!$externalId) {
                                $externalId = 1;
                            }

                            $productInstance = new ProductInstance();
                            $productInstance->user_id = $this->userId;
                            $productInstance->project_id = $this->projectId;
                            $productInstance->product_id = $productId;
                            $productInstance->customer_id = $customerId;
                            $productInstance->is_auto_created = 1;
                            $productInstance->external_id = $externalId;
                            if ($productInstance->save()) {
                                $productInstanceId = $productInstance->id;
                            } else {
                                $this->apiResponse->setError($productInstance->getErrors());
                                return;
                            }
                        } else {
                            $productInstanceId = $productInstance->id;
                        }
                    } else {
                        if (!$productInstanceId) {
                            $this->apiResponse->setError('Для данного типа продукта нужно по api создать инстанс');
                            return;
                        }
                    }

                    $subscription = Subscription::add($this->userId, $this->projectId, $customerId, $productId, $productInstanceId, $rateId, $skipTransactionRemainingDays);
                    if ($subscription->getErrors()) {
                        $this->apiResponse->setError($subscription->getErrors());
                        return;
                    }
                }
            }
        }

        $this->apiResponse->data = [
            'customers' => $customers,
        ];
    }

    #[OA\Post(
        path: '/customer',
        summary: 'Создать клиента',
        tags: ['Клиенты'],
        parameters: [
            new OA\Parameter(
                name: 'email',
                in: 'query',
                description: 'Email',
                required: true,
                schema: new OA\Schema(type: 'string')
            ),
            new OA\Parameter(
                name: 'phone',
                in: 'query',
                description: 'Телефон',
                required: true,
                schema: new OA\Schema(type: 'string')
            ),
            new OA\Parameter(
                name: 'created_at',
                in: 'query',
                description: 'Дата создания',
                required: false,
                schema: new OA\Schema(type: 'integer')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Успешный ответ',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'id', type: 'integer', example: 1),
                    ]
                )
            ),
            new OA\Response(response: 401, description: 'Не авторизован'),
        ],
        security: [['bearerAuth' => []]]
    )]
    private function create()
    {
        $email = TextHelper::trim(Yii::$app->request->getBodyParam('email'));
        $phone = TextHelper::trim(Yii::$app->request->getBodyParam('phone'));
        $externalId = TextHelper::trim(Yii::$app->request->getBodyParam('external_id'));
        $contractId = TextHelper::trim(Yii::$app->request->getBodyParam('contract_id'));
        $createdAt = TextHelper::trim(Yii::$app->request->getBodyParam('created_at'));

        if (!$email && !$phone) {
            $this->apiResponse->setError('Заполните что-то из контактов: email, phone', false);
            return;
        }

        $model = Customer::find()
            ->where(['email' => $email, 'project_id' => $this->projectId])
            ->one();

        if (!$model) {
            $model = Customer::find()
                ->where(['phone' => $phone, 'project_id' => $this->projectId])
                ->one();
        }

        if ($model) {
            $this->apiResponse->data = [
                'id' => $model->id
            ];
            return;
        }

        if ($createdAt) {
            if (!is_numeric($createdAt)) {
                $createdAt = strtotime($createdAt);
            }
        }

        $model = new Customer();
        $model->user_id = $this->userId;
        $model->project_id = $this->projectId;
        $model->email = $email;
        $model->phone = $phone;
        $model->external_id = $externalId;
        $model->contract_id = $contractId;
        $model->is_active = 1;
        $model->balance = 0;
        $model->check_access_type_id = Customer::CHECK_ACCESS_TYPE_DEFAULT;
        $model->hash = HashHelper::getUuid4Hash();

        if ($createdAt) {
            $model->created_at = $createdAt;
        }

        if ($model->save()) {
            EventQueue::add($model->id, EventQueue::EVENT_REGISTER);
            $this->apiResponse->data = [
                'id' => $model->id
            ];
        } else {
            $this->apiResponse->setError($model->getErrors());
        }
    }

    #[OA\Get(
        path: '/customer/get-balance-by-email',
        summary: 'Получить баланс клиента по email',
        tags: ['Клиенты'],
        parameters: [
            new OA\Parameter(
                name: 'email',
                in: 'query',
                description: 'Email',
                required: true,
                schema: new OA\Schema(type: 'string')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Успешный ответ',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'data.email', type: 'string', example: 1),
                    ]
                )
            ),
            new OA\Response(response: 401, description: 'Не авторизован'),
        ],
        security: [['bearerAuth' => []]]
    )]
    public function actionGetBalanceByEmail()
    {
        $email = Yii::$app->getRequest()->getQueryParam('email');
        $customer = Customer::findOne(['email' => $email]);
        if ($customer) {
            $result = [
                'id' => $customer->id,
                'email' => $customer->email,
                'balance' => $customer->balance,
                'balance_formatted' => CurrencyHelper::format($customer->balance),
            ];
            $this->apiResponse->data = $result;
        } else {
            $this->apiResponse->setError('Customer not found: ' . $email);
        }
    }

    #[OA\Get(
        path: '/customer/get-balance-list',
        summary: 'Получить балансы клиентов',
        tags: ['Клиенты'],
        parameters: [
            new OA\Parameter(
                name: 'offset',
                in: 'query',
                schema: new OA\Schema(type: 'integer')
            ),
            new OA\Parameter(
                name: 'limit',
                in: 'query',
                schema: new OA\Schema(type: 'integer')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Успешный ответ',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'data.email', type: 'string', example: 1),
                    ]
                )
            ),
            new OA\Response(response: 401, description: 'Не авторизован'),
        ],
        security: [['bearerAuth' => []]]
    )]
    public function actionGetBalanceList()
    {
        $offset = Yii::$app->getRequest()->getQueryParam('offset', 0);
        $limit = Yii::$app->getRequest()->getQueryParam('limit', 100);

        if ($limit > 1000) {
            $limit = 1000;
        }

        if ($offset < 0) {
            $offset = 0;
        }

        $data = Customer::find()->where(['project_id' => $this->projectId])
            ->select('id, email, balance')
            ->limit($limit)
            ->offset($offset)
            ->asArray()
            ->all();

        $this->apiResponse->data = $data;
    }

    #[OA\GET(
        path: '/customer',
        summary: 'Информация о клиенте',
        tags: ['Клиенты'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'string')
            ),
            new OA\Parameter(
                name: 'external_id',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'string')
            ),
            new OA\Parameter(
                name: 'email',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'string')
            ),
            new OA\Parameter(
                name: 'is_ignore_find_error',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'string')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Успешный ответ',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'data.email', type: 'string', example: 1),
                    ]
                )
            ),
            new OA\Response(response: 401, description: 'Не авторизован'),
        ],
        security: [['bearerAuth' => []]]
    )]
    private function getInfo()
    {
        $email = Yii::$app->getRequest()->getQueryParam('email');
        $id = Yii::$app->getRequest()->getQueryParam('id');
        $externalId = Yii::$app->getRequest()->getQueryParam('external_id');
        $isIgnoreFindError = Yii::$app->getRequest()->getQueryParam('is_ignore_find_error');

        $customer = null;

        if ($email) {
            $customer = Customer::findOne(['email' => $email, 'project_id' => $this->projectId]);
        }

        if (!$customer) {
            if ($id) {
                $customer = Customer::findOne(['id' => $id, 'project_id' => $this->projectId]);
            }
        }

        if (!$customer) {
            if ($externalId) {
                $customer = Customer::findOne(['external_id' => $externalId, 'project_id' => $this->projectId]);
            }
        }

        if ($customer) {

            $subcriptions = Subscription::find()
                ->select(
                    [
                        'id',
                        'product_id',
                        'product_instance_id',
                        'rate_id',
                        'is_free_period',
                        'expires_at',
                        'debiting_date_at',
                        'debiting_processed_at'
                    ]
                )
                ->where(['customer_id' => $customer->id])
                ->asArray()
                ->all();

            $productInstance = ProductInstance::find()
                ->select(
                    [
                        'id',
                        'project_id',
                        'external_id',
                        'is_auto_created',
                        'code',
                        'name',
                        'description',
                    ]
                )
                ->where(['customer_id' => $customer->id])
                ->asArray()
                ->all();

            $result = [
                'id' => $customer->id,
                'email' => $customer->email,
                'balance' => $customer->balance,
                'subscriptions' => $subcriptions,
                'product_instances' => $productInstance,
            ];
            $this->apiResponse->data = $result;
        } else {
            if ($isIgnoreFindError) {
                $this->apiResponse->data = [];
            } else {
                $this->apiResponse->setError('Customer not found');
            }
        }
    }
}

