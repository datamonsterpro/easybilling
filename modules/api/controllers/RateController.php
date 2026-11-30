<?php

namespace app\modules\api\controllers;

use app\models\Customer;
use app\models\Rate;
use app\models\Subscription;
use app\modules\api\components\ApiController;
use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'Подписки',
    description: 'Управление подписками клиентов'
)]
class RateController extends ApiController
{

    #[OA\Get(
        path: '/rate/get-default-rate',
        summary: 'Получить тариф по умолчанию',
        tags: ['Подписки'],
        parameters: [
            new OA\Parameter(
                name: 'product_id',
                in: 'query',
                description: 'ID продукта',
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
    public function actionGetDefaultRate()
    {
        $productId = \Yii::$app->request->get('product_id');
        $model = Rate::find()
            ->where(
                [
                    'project_id' => $this->projectId,
                    'is_active' => 1,
                    'is_hidden' => 0,
                    'is_default' => 1,
                    'product_id' => $productId
                ]
            )
            ->one();

        if ($model) {
            $this->apiResponse->data = [
                'id' => $model->id,
                'name' => $model->name,
            ];
        } else {
            $this->apiResponse->setError('Тариф по умолчанию для продукта ' . $productId . ' не найден');
        }
    }

    #[OA\Get(
        path: '/rate/get-active-rate-list',
        summary: 'Список активных тарифов для продукта',
        tags: ['Подписки'],
        parameters: [
            new OA\Parameter(
                name: 'product_id',
                in: 'query',
                description: 'ID продукта',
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
    public function actionGetActiveRateList()
    {
        $productId = \Yii::$app->request->get('product_id');
        $customerEmail = \Yii::$app->request->get('customer_email');
        $customerId = \Yii::$app->request->get('customer_id');

        if (!$productId) {
            $this->apiResponse->setError('product_id is empty');
            return;
        }

        $customer = null;
        if ($customerEmail) {
            $customer = Customer::findOne(['email' => $customerEmail, 'project_id' => $this->projectId]);
        } else {
            if ($customerId) {
                $customer = Customer::findOne(['id' => $customerId, 'project_id' => $this->projectId]);
            }
        }

        if ($customer) {
            $customerId = $customer->id;
        } else {
            $this->apiResponse->setError('Кастомер не найден, email = ' . $customerEmail);
            return;
        }


        $models = Rate::find()
            ->where(
                [
                    'project_id' => $this->projectId,
                    'is_active' => 1,
                    'is_hidden' => 0,
                    'product_id' => $productId
                ]
            )
            ->orderBy('cost DESC')
            ->limit(20)
            ->all();

        $result = [];

        foreach ($models as $model) {
            $isCurrent = Subscription::find()
                ->where(
                    [
                        'customer_id' => $customerId,
                        'project_id' => $this->projectId,
                        'rate_id' => $model->id
                    ]
                )
                ->exists();

            $comment = '';

            if ($isCurrent) {
                $comment = 'Текущий тариф';
            }

            $result[] = [
                'id' => $model->id,
                'name' => $model->name,
                'comment' => $comment,
                'is_current' => $isCurrent,
            ];
        }

        $this->apiResponse->data = $result;
    }

}