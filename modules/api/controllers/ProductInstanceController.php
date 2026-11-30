<?php

namespace app\modules\api\controllers;

use app\models\Customer;
use app\models\Product;
use app\models\ProductInstance;
use app\models\Subscription;
use app\modules\api\components\ApiController;
use Yii;
use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'Экземпляры продуктов',
    description: 'Создание и изменение. Для подписки на номера и аналогичные кейсы,'
)]
class ProductInstanceController extends ApiController
{

    public function actionIndex()
    {
        if (Yii::$app->request->isPost) {
            $this->create();
        }
        if (Yii::$app->request->isDelete) {
            $this->delete();
        }
    }

    #[OA\Post(
        path: '/product-instance',
        summary: 'Создать экземпляр продукта',
        tags: ['Экземпляры продуктов'],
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
                name: 'external_id',
                in: 'query',
                description: 'ID экземпляра продукта в вашей БД',
                required: true,
                schema: new OA\Schema(type: 'integer')
            ),
            new OA\Parameter(
                name: 'code',
                description: 'Справочное значение кода продукта',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'string')
            ),
            new OA\Parameter(
                name: 'name',
                description: 'Справочное название продукта',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'string')
            ),
            new OA\Parameter(
                name: 'description',
                description: 'Справочное описание  продукта',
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
    private function create()
    {
        $customerId = \Yii::$app->request->getBodyParam('customer_id');
        $productId = \Yii::$app->request->getBodyParam('product_id');
        $externalId = \Yii::$app->request->getBodyParam('external_id');
        $code = \Yii::$app->request->getBodyParam('code');
        $name = \Yii::$app->request->getBodyParam('name');
        $description = \Yii::$app->request->getBodyParam('description');

        $customer = Customer::findOne(['id' => $customerId, 'project_id' => $this->projectId]);
        if (!$customer) {
            $this->apiResponse->setError('Customer not found', false);
            return false;
        }

        $product = Product::findOne(['id' => $productId, 'project_id' => $this->projectId]);
        if (!$product) {
            $this->apiResponse->setError('Product not found', false);
            return false;
        }

        if ($product->is_auto_create_instance) {
            $this->apiResponse->setError('Product in auto_create_instance mode', false);
            return false;
        }

        $instance = ProductInstance::findOne(['product_id' => $productId, 'external_id' => $externalId]);
        if (!$instance) {
            $model = new ProductInstance();
            $model->user_id = $this->userId;
            $model->project_id = $this->projectId;
            $model->is_auto_created = 0;
            $model->product_id = $productId;
            $model->external_id = $externalId;
            $model->customer_id = $customerId;
            $model->code = $code;
            $model->name = $name;
            $model->description = $description;
            if ($model->save()) {
                $this->apiResponse->data = [
                    'id' => $model->id
                ];
            } else {
                $this->apiResponse->setError($model->errors, false);
            }
        } else {
            $this->apiResponse->setError('Instance exists', false);
            return false;
        }
    }

    #[OA\Delete(
        path: '/product-instance',
        summary: 'Удалить экземпляр продукта',
        tags: ['Экземпляры продуктов'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'query',
                required: true,
                schema: new OA\Schema(type: 'integer')
            ),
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
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Успешный ответ',
                content: new OA\JsonContent()
            ),
            new OA\Response(response: 401, description: 'Не авторизован'),
        ],
        security: [['bearerAuth' => []]]
    )]
    private function delete()
    {
        $customerId = \Yii::$app->request->getBodyParam('customer_id');
        $productId = \Yii::$app->request->getBodyParam('product_id');
        $id = \Yii::$app->request->getBodyParam('id');

        $instance = ProductInstance::findOne(['product_id' => $productId, 'id' => $id, 'customer_id' => $customerId]);

        if (!$instance) {
            $this->apiResponse->setError('Instance not found', false);
            return;
        }

        $subscriptionId = Subscription::find()->select('id')->where(['product_instance_id' => $instance->id])->scalar();

        if ($subscriptionId) {
            $this->apiResponse->setError('Instance use in subscription #' . $subscriptionId, false);
        } else {
            $instance->delete();
        }
    }

}