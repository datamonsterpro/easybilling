<?php

namespace app\modules\api\controllers;

use app\models\PaymentFormMethod;
use app\modules\api\components\ApiController;
use Yii;
use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'Платежи и закрывающие документы'
)]
class PaymentFormMethodController extends ApiController
{
    public function actionIndex()
    {
        if (Yii::$app->request->isGet) {
            $this->getList();
        }
    }

    #[OA\Get(
        path: '/payment-form-method',
        summary: 'Список способов оплат через форму',
        tags: ['Платежи и закрывающие документы'],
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
    private function getList()
    {
        $models = PaymentFormMethod::find()
            ->where(['project_id' => $this->projectId, 'is_active' => 1])
            ->asArray()
            ->all();
        $this->apiResponse->data = $models;
    }
}