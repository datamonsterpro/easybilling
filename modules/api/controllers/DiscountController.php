<?php

namespace app\modules\api\controllers;

use app\models\CustomerDiscount;
use app\models\Transaction;
use app\modules\api\components\ApiController;
use Yii;
use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'Скидки',
    description: 'Операции с скидками'
)]
class DiscountController extends ApiController
{

    public function actionIndex()
    {
        if (\Yii::$app->request->isPost) {
            $this->create();
        }
    }

    #[OA\Post(
        path: '/discount',
        summary: 'Создать скидку для клиента',
        tags: ['Скидки'],
        parameters: [
            new OA\Parameter(
                name: 'customer_id',
                in: 'query',
                required: true,
                schema: new OA\Schema(type: 'integer')
            ),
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
                name: 'discount_percent',
                in: 'query',
                required: true,
                schema: new OA\Schema(type: 'integer')
            ),
            new OA\Parameter(
                name: 'discount_amount',
                in: 'query',
                required: true,
                schema: new OA\Schema(type: 'integer')
            ),
            new OA\Parameter(
                name: 'expires_at',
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
    private function create()
    {
        $customerId = (int)Yii::$app->request->getBodyParam('customer_id');
        $productId = (int)Yii::$app->request->getBodyParam('product_id');
        $rateId = (int)Yii::$app->request->getBodyParam('rate_id');
        $discountPercent = (int)Yii::$app->request->getBodyParam('discount_percent');
        $discountAmount = (int)Yii::$app->request->getBodyParam('discount_amount');
        $expiresAt = (int)Yii::$app->request->getBodyParam('expires_at');

        $model = new CustomerDiscount();
        $model->user_id = $this->userId;
        $model->project_id = $this->projectId;
        $model->customer_id = $customerId;
        $model->product_id = $productId;
        $model->rate_id = $rateId;
        $model->discount_percent = $discountPercent;
        $model->discount_amount = $discountAmount;
        $model->expires_at = $expiresAt;

        if ($model->save()) {
            $this->apiResponse->data = [
                'id' => $model->id
            ];
        } else {
            $this->apiResponse->setError($model->errors);
        }

    }

    #[OA\Post(
        path: '/discount/remove-all',
        summary: 'Удалить все скидки клиента',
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
            CustomerDiscount::deleteAll(['customer_id' => $customerId, 'project_id' => $this->projectId]);
        }
        $this->apiResponse->data = 'done';
    }

}