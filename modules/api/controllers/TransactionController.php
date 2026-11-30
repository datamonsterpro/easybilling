<?php

namespace app\modules\api\controllers;

use app\models\Customer;
use app\models\InvoiceLog;
use app\models\Product;
use app\models\Rate;
use app\models\Transaction;
use app\modules\api\components\ApiController;
use Mpdf\Tag\Tr;
use Yii;

use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'Транзакции',
    description: 'Операции с платежами'
)]
class TransactionController extends ApiController
{

    public function actionIndex()
    {
        if (Yii::$app->request->isPost) {
            $this->create();
        }
//        if (Yii::$app->request->isGet) {
//
//        }
//        if (Yii::$app->request->isPut) {
//
//        }
//        if (Yii::$app->request->isDelete) {
//
//        }
    }

    #[OA\Post(
        path: '/transaction/income',
        summary: 'Создать транзакцию на входящий платеж (пополнение)',
        tags: ['Транзакции'],
        parameters: [
            new OA\Parameter(
                name: 'customer_id',
                in: 'query',
                required: true,
                schema: new OA\Schema(type: 'integer')
            ),
            new OA\Parameter(
                name: 'type_id',
                in: 'query',
                required: true,
                schema: new OA\Schema(type: 'integer')
            ),
            new OA\Parameter(
                name: 'payment_type_id',
                in: 'query',
                required: true,
                schema: new OA\Schema(type: 'integer')
            ),
            new OA\Parameter(
                name: 'amount',
                in: 'query',
                required: true,
                schema: new OA\Schema(type: 'integer')
            ),
            new OA\Parameter(
                name: 'invoice_id',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'integer')
            ),
            new OA\Parameter(
                name: 'external_transaction_id',
                description: 'Укажите здесь id транзакции из банка или платежного сервиса, чтобы потом было понятно какой платеж куда зачислился',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'integer')
            ),
            new OA\Parameter(
                name: 'comment',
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
                        new OA\Property(property: 'id', type: 'integer', example: 1),
                    ]
                )
            ),
            new OA\Response(response: 401, description: 'Не авторизован'),
        ],
        security: [['bearerAuth' => []]]
    )]
    public function actionIncome()
    {
        $this->create(Transaction::ACTION_ID_INCOME);
    }

    #[OA\Post(
        path: '/transaction/remove-all',
        summary: 'Удалить все транзакции кастомера',
        tags: ['Транзакции'],
        parameters: [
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
    public function actionRemoveAll()
    {
        $customerId = (int)Yii::$app->request->getBodyParam('customer_id');
        if ($customerId) {
            Transaction::deleteAll(['customer_id' => $customerId, 'project_id' => $this->projectId]);
        }
        $this->apiResponse->data = 'done';
    }

    #[OA\Post(
        path: '/transaction/outgoing',
        summary: 'Создать транзакцию на исходящий платеж (списание)',
        tags: ['Транзакции'],
        parameters: [
            new OA\Parameter(
                name: 'customer_id',
                in: 'query',
                required: true,
                schema: new OA\Schema(type: 'integer')
            ),
            new OA\Parameter(
                name: 'type_id',
                in: 'query',
                required: true,
                schema: new OA\Schema(type: 'integer')
            ),
            new OA\Parameter(
                name: 'amount',
                in: 'query',
                required: true,
                schema: new OA\Schema(type: 'integer')
            ),
            new OA\Parameter(
                name: 'product_id',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'integer')
            ),
            new OA\Parameter(
                name: 'rate_id',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'integer')
            ),
            new OA\Parameter(
                name: 'comment',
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
                        new OA\Property(property: 'id', type: 'integer', example: 1),
                    ]
                )
            ),
            new OA\Response(response: 401, description: 'Не авторизован'),
        ],
        security: [['bearerAuth' => []]]
    )]
    public function actionOutgoing()
    {
        $this->create(Transaction::ACTION_ID_OUTGOING);
    }

    #[OA\Get(
        path: '/transaction/history-by-customer-all-categories',
        summary: 'Список транзакций по клиенту по всем категориям',
        tags: ['Транзакции'],
        parameters: [
            new OA\Parameter(
                name: 'email',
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
    public function actionHistoryByCustomerAllCategories()
    {
        $result = [];
        $email = Yii::$app->request->get('email');

        $customer = Customer::findOne(['email' => $email, 'project_id' => $this->projectId]);

        if (!$customer) {
            $this->apiResponse->setError('Клиент с email ' . $email . ' не найден', false);
            return;
        }

        $categories = [
            [
                'ids' => [Transaction::CATEGORY_ID_INCOME, Transaction::CATEGORY_ID_OUTGOING_SUBSCRIPTION],
                'name' => 'Основные транзакции',
                'id' => 'common',
            ],
            [
                'ids' => [Transaction::CATEGORY_ID_OUTGOING_TRAFFIC],
                'name' => 'Списания за трафик/токены',
                'id' => 'traffic'
            ],
            [
                'ids' => [Transaction::CATEGORY_ID_OUTGOING_OTHER],
                'name' => 'Прочее',
                'id' => 'other'
            ]
        ];

        foreach ($categories as $category) {
            $items = Transaction::find()
                ->select(['id', 'category_id', 'action_id', 'external_transaction_id', 'amount', 'amount_abs', 'comment', 'created_at'])
                ->where(['customer_id' => $customer->id, 'category_id' => $category['ids'], 'project_id' => $this->projectId])
                ->orderBy(['created_at' => SORT_DESC])
                ->limit(100)
                ->asArray()
                ->all();
            $item = [
                'category' => [
                    'id' => $category['id'],
                    'name' => $category['name'],
                ],
                'items' => $items
            ];
            $result[$category['id']] = $item;
        }
        $this->apiResponse->data = $result;
    }

    #[OA\Post(
        path: '/transaction',
        summary: 'Создать транзакцию',
        tags: ['Транзакции'],
        parameters: [
            new OA\Parameter(
                name: 'customer_id',
                in: 'query',
                required: true,
                schema: new OA\Schema(type: 'integer')
            ),
            new OA\Parameter(
                name: 'action_id',
                in: 'query',
                required: true,
                schema: new OA\Schema(type: 'integer')
            ),
            new OA\Parameter(
                name: 'type_id',
                in: 'query',
                required: true,
                schema: new OA\Schema(type: 'integer')
            ),
            new OA\Parameter(
                name: 'payment_type_id',
                in: 'query',
                required: true,
                schema: new OA\Schema(type: 'integer')
            ),
            new OA\Parameter(
                name: 'category_id',
                in: 'query',
                required: true,
                schema: new OA\Schema(type: 'integer')
            ),
            new OA\Parameter(
                name: 'amount',
                in: 'query',
                required: true,
                schema: new OA\Schema(type: 'integer')
            ),
            new OA\Parameter(
                name: 'external_transaction_id',
                description: 'Укажите здесь id транзакции из банка или платежного сервиса, чтобы потом было понятно какой платеж куда зачислился',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'integer')
            ),
            new OA\Parameter(
                name: 'product_id',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'integer')
            ),
            new OA\Parameter(
                name: 'rate_id',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'integer')
            ),
            new OA\Parameter(
                name: 'comment',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'string')
            ),
            new OA\Parameter(
                name: 'created_at',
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
    private function create($actionId = null)
    {
        $productId = (int)Yii::$app->request->getBodyParam('product_id');
        $rateId = (int)Yii::$app->request->getBodyParam('rate_id');

        $customerId = (int)Yii::$app->request->getBodyParam('customer_id');
        $invoiceId = (int)Yii::$app->request->getBodyParam('invoice_id');
        $categoryId = (int)Yii::$app->request->getBodyParam('category_id');

        if (!$actionId) {
            $actionId = (int)Yii::$app->request->getBodyParam('action_id');
        }

        $typeId = (int)Yii::$app->request->getBodyParam('type_id');
        $paymentTypeId = (int)Yii::$app->request->getBodyParam('payment_type_id');
        $externalTransactionId = Yii::$app->request->getBodyParam('external_transaction_id');
        $amount = (float)Yii::$app->request->getBodyParam('amount');
        $comment = Yii::$app->request->getBodyParam('comment');
        $createdAt = Yii::$app->request->getBodyParam('created_at');

        if ($amount < Transaction::AMOUNT_MIN) {
            $this->apiResponse->setError('Сумма должна быть >= ' . Transaction::AMOUNT_MIN);
            return;
        }

        if ($actionId === Transaction::ACTION_ID_INCOME) {
            if ($invoiceId) {
                $invoice = InvoiceLog::findOne(['id' => $invoiceId, 'project_id' => $this->projectId]);
                if (!$invoice) {
                    $this->apiResponse->setError('Не найден invoice. id: ' . $invoiceId);
                    return;
                }
            }
        }

        $customer = Customer::findOne(['id' => $customerId, 'project_id' => $this->projectId]);

        if (!$customer) {
            $this->apiResponse->setError('Кастомер не найден, id = ' . $customerId);
            return;
        }

        if ($actionId === Transaction::ACTION_ID_OUTGOING) {
            $product = Product::findOne(['id' => $productId, 'project_id' => $this->projectId]);

            if (!$product) {
                $this->apiResponse->setError('Продукт не найден, id = ' . $productId);
                return;
            }

            if ($rateId) {
                $rate = Rate::findOne(['id' => $rateId, 'project_id' => $this->projectId]);
                if (!$rate) {
                    $this->apiResponse->setError('Тариф не найден, id = ' . $rateId);
                    return;
                }
            }
        } else {
            if ($productId) {
                $this->apiResponse->setError('Для входящих платежей продукт указывать не надо, id = ' . $productId);
                return;
            }
            if ($rateId) {
                $this->apiResponse->setError('Для входящих платежей тариф указывать не надо, id = ' . $rateId);
                return;
            }
        }

        $transaction = Transaction::find()
            ->where(
                [
                    'customer_id' => $customerId,
                    'external_transaction_id' => $externalTransactionId
                ]
            )
            ->one();

        if ($transaction) {
            $this->apiResponse->setError('Транзакция с external_transaction_id  ' . $externalTransactionId . ' уже есть для клиента ' . $customerId);
            return;
        }

        $result = null;
        switch ($actionId) {
            case Transaction::ACTION_ID_OUTGOING:
                $result = Transaction::addOutgoing($customerId, $productId, $rateId, $typeId, $categoryId, $externalTransactionId, $amount, $comment, $createdAt);
                break;
            case Transaction::ACTION_ID_INCOME:
                $result = Transaction::addIncome($customerId, $typeId, $paymentTypeId, $externalTransactionId, $amount, $comment, null, null, null, null, $invoiceId, $createdAt);
                break;
        }

        if (is_numeric($result)) {
            $this->apiResponse->data = [
                'id' => $result
            ];
        } else {
            $this->apiResponse->setError($result);
        }
    }
}