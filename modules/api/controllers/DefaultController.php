<?php

namespace app\modules\api\controllers;

use app\modules\api\components\ApiController;
use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'Example API',
    description: 'Пример документации API с использованием Swagger 3.0'
)]
#[OA\Server(
    url: 'https://api.example.com/v1',
    description: 'Production сервер'
)]
#[OA\Server(
    url: 'https://staging.api.example.com/v1',
    description: 'Staging сервер'
)]
class DefaultController extends ApiController
{
    #[OA\Get(
        path: '/users',
        summary: 'Получить список пользователей',
        description: 'Возвращает постраничный список всех пользователей',
        tags: ['Users'],
        parameters: [
            new OA\Parameter(
                name: 'page',
                in: 'query',
                description: 'Номер страницы',
                required: false,
                schema: new OA\Schema(type: 'integer', default: 1)
            ),
            new OA\Parameter(
                name: 'per_page',
                in: 'query',
                description: 'Количество записей на странице',
                required: false,
                schema: new OA\Schema(type: 'integer', default: 15)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Успешный ответ',
                content: new OA\JsonContent(
                    properties: [
//                        new OA\Property(property: 'data', type: 'array',
//                            items: new OA\Items(ref: '#/components/schemas/User')
//                        ),
                        new OA\Property(property: 'total', type: 'integer', example: 100),
                        new OA\Property(property: 'page', type: 'integer', example: 1),
                    ]
                )
            ),
            new OA\Response(response: 401, description: 'Не авторизован'),
        ],
        security: [['bearerAuth' => []]]
    )]
    public function actionIndex()
    {
        $this->apiResponse->setMessage('test api');
    }

    public function actionTest()
    {
        $debug = [
            'post' => $_POST,
            'request' => $_REQUEST,
        ];
    }
}
