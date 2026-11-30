<?php

namespace app\modules\api\controllers;

use app\models\User;
use app\modules\api\components\ApiController;
use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'Аккаунт',
)]
class AccountController extends ApiController
{
    #[OA\Post(
        path: '/account/check',
        summary: 'Проверка доступа по токену',
        tags: ['Аккаунт'],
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
    public function actionCheck()
    {
        $user = User::findOne($this->userId);
        if ($user) {
            $this->apiResponse->data = [
                'email' => $user->email,
                'phone' => $user->phone
            ];
        } else {
            $this->apiResponse->setError('user not found', false);
        }
    }

}