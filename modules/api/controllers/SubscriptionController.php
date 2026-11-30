<?php

namespace app\modules\api\controllers;

use app\models\Customer;
use app\models\Product;
use app\models\ProductInstance;
use app\models\Rate;
use app\models\Subscription;
use app\models\SubscriptionChangeLog;
use app\models\Transaction;
use app\modules\api\components\ApiController;
use Yii;

use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'Подписки',
    description: 'Управление подписками клиентов'
)]
class SubscriptionController extends ApiController
{


    public function actionIndex()
    {
        if (Yii::$app->request->isPost) {
            $this->create();
        }
        if (Yii::$app->request->isGet) {
            $this->getList();
        }
        if (Yii::$app->request->isDelete) {
            $this->delete();
        }
    }

    #[OA\Get(
        path: '/subscription',
        summary: 'Список подписок по клиенту',
        tags: ['Подписки'],
        parameters: [
            new OA\Parameter(
                name: 'customer_id',
                in: 'query',
                required: true,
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
    private function getList()
    {
        $customerId = \Yii::$app->request->get('customer_id');

        $customer = Customer::findOne(['id' => $customerId, 'project_id' => $this->projectId]);
        if (!$customer) {
            $this->apiResponse->setError('Customer not found', false);
            return;
        }

        $attrs = [
            'customer_id',
            'product_id',
            'product_instance_id',
            'rate_id',
            'is_free_period',
            'free_period_end_date_at',
            'debiting_date_at'
        ];

        $result = Subscription::find()
            ->select($attrs)
            ->where(['customer_id' => $customerId, 'project_id' => $this->projectId])
            ->asArray()
            ->all();

        $this->apiResponse->data = $result;
    }

    #[OA\Delete(
        path: '/subscription',
        summary: 'Удалить подписку у клиента',
        tags: ['Подписки'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                description: 'ID подписки',
                in: 'query',
                required: true,
                schema: new OA\Schema(type: 'integer')
            ),
            new OA\Parameter(
                name: 'customer_id',
                in: 'query',
                required: true,
                schema: new OA\Schema(type: 'integer')
            )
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
    private function delete()
    {
        $customerId = \Yii::$app->request->getBodyParam('customer_id');
        $id = \Yii::$app->request->getBodyParam('id');
        /**
         * @var $subscription Subscription
         */
        $subscription = Subscription::find()
            ->where([
                'customer_id' => $customerId,
                'id' => $id
            ])
            ->one();

        if ($subscription) {
            $subscription->delete();
            $log = new SubscriptionChangeLog();
            $log->user_id = $subscription->user_id;
            $log->project_id = $subscription->project_id;
            $log->customer_id = $subscription->customer_id;
            $log->product_id = $subscription->product_id;
            $log->product_instance_id = $subscription->product_instance_id;
            $log->action_id = SubscriptionChangeLog::ACTION_ID_DELETE;
            $log->rate_id = $subscription->rate_id;
            $log->save();
        } else {
            $this->apiResponse->setError('Subscription not found', false);
        }
    }

    #[OA\Post(
        path: '/subscription',
        summary: 'Создать подписку у клиента',
        tags: ['Подписки'],
        parameters: [
            new OA\Parameter(
                name: 'product_id',
                in: 'query',
                required: true,
                schema: new OA\Schema(type: 'integer')
            ),
            new OA\Parameter(
                name: 'rate_id',
                in: 'query',
                required: true,
                schema: new OA\Schema(type: 'integer')
            ),
            new OA\Parameter(
                name: 'customer_id',
                in: 'query',
                description: '',
                required: true,
                schema: new OA\Schema(type: 'integer')
            ),
            new OA\Parameter(
                name: 'customer_email',
                in: 'query',
                description: '',
                required: true,
                schema: new OA\Schema(type: 'string')
            ),
            new OA\Parameter(
                name: 'product_instance_id',
                description: 'Только для продуктов с созданием экземпляров по api',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'integer')
            ),
            new OA\Parameter(
                name: 'skip_transaction_remaining_days',
                description: 'Не списывать оплату за остаток дней текущего месяца (поставьте 1 при переносе клиентов)',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'integer')
            ),
            new OA\Parameter(
                name: 'skip_duplicate_error',
                description: 'Возвращать код 200, если подписка уже есть',
                in: 'query',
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
        $productId = \Yii::$app->request->getBodyParam('product_id');
        $productInstanceId = \Yii::$app->request->getBodyParam('product_instance_id');
        $rateId = \Yii::$app->request->getBodyParam('rate_id');
        $customerId = \Yii::$app->request->getBodyParam('customer_id');
        $customerEmail = \Yii::$app->request->getBodyParam('customer_email');
        $skipTransactionRemainingDays = \Yii::$app->request->getBodyParam('skip_transaction_remaining_days');
        $skipDuplicateError = \Yii::$app->request->getBodyParam('skip_duplicate_error', 0);

        if ($customerId) {
            $model = Subscription::find()
                ->where(
                    [
                        'customer_id' => $customerId,
                        'product_id' => $productId,
                        'rate_id' => $rateId
                    ])
                ->one();
            if ($model) {
                $msg = 'Подписка уже есть: customer_id - ' . $customerId . ', product_id - ' . $productId . ', rate_id - ' . $rateId;
                if ($skipDuplicateError) {
                    $this->apiResponse->data = [
                        'id' => $model->id,
                        'comment' => $msg,
                    ];
                } else {
                    $this->apiResponse->setError($msg);
                }
                return;
            }
        }

        $db = Yii::$app->db;
        $transaction = $db->beginTransaction();

        try {
            $product = Product::findOne(['id' => $productId, 'project_id' => $this->projectId]);

            if (!$product) {
                $this->apiResponse->setError('Продукт не найден, id = ' . $productId);
                return;
            }

            if ($customerEmail) {
                $customer = Customer::findOne(['email' => $customerEmail, 'project_id' => $this->projectId]);
                if ($customer) {
                    $customerId = $customer->id;
                } else {
                    $this->apiResponse->setError('Кастомер не найден, email = ' . $customerEmail);
                    return;
                }
            }

            if ($product->is_auto_create_instance) {
                $productInstance = ProductInstance::find()->where(
                    [
                        'product_id' => $productId,
                        'customer_id' => $customerId,
                    ]
                )
                    ->one();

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

            $subscription = Subscription::find()
                ->where([
                    'customer_id' => $customerId,
                    'product_id' => $productId,
                    'product_instance_id' => $productInstanceId,
                    'rate_id' => $rateId,
                ])
                ->one();

            if (!$subscription) {
                $subscription = Subscription::add($this->userId, $this->projectId, $customerId, $productId, $productInstanceId, $rateId, $skipTransactionRemainingDays);
                if ($subscription->getErrors()) {
                    $this->apiResponse->setError($subscription->getErrors());
                } else {
                    $this->apiResponse->data = [
                        'id' => $subscription->id
                    ];
                }
            } else {
                $this->apiResponse->setError('Подписка уже установлена, id: ' . $subscription->id);
            }
            $transaction->commit();
        } catch (\Exception $e) {
            $transaction->rollBack();
            $this->apiResponse->setError($e->getMessage());
            Yii::error($e->getMessage(), __METHOD__);
        } catch (\Throwable $e) {
            $this->apiResponse->setError($e->getMessage());
            Yii::error($e->getMessage(), __METHOD__);
            $transaction->rollBack();
        }
    }
}