<?php

namespace app\modules\api\controllers;

use app\models\Product;
use app\modules\api\components\ApiController;
use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'Продукты',
)]
class ProductController extends ApiController
{

    #[OA\Get(
        path: '/product/get-default-product',
        summary: 'Получить продукт по умолчанию',
        tags: ['Продукты'],
        parameters: [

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
    public function actionGetDefaultProduct()
    {
        $model = Product::find()
            ->where(
                [
                    'project_id' => $this->projectId,
                    'is_active' => 1,
                    'is_default' => 1,
                ]
            )
            ->one();

        if ($model) {
            $this->apiResponse->data = [
                'id' => $model->id,
                'name' => $model->name,
            ];
        } else {
            $this->apiResponse->setError('Продукт по умолчанию не найден');
        }
    }

}