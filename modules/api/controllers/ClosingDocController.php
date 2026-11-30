<?php

namespace app\modules\api\controllers;

use app\components\ArrayHelper;
use app\components\helpers\DateHelper;
use app\models\ClosingDoc;
use app\models\Customer;
use app\models\Transaction;
use app\modules\api\components\ApiController;
use Yii;
use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'Платежи и закрывающие документы'
)]
class ClosingDocController extends ApiController
{

    public function actionIndex()
    {
        if (Yii::$app->request->isGet) {
            $this->get();
        }
        if (Yii::$app->request->isPost) {
            $this->create();
        }
    }

    #[OA\Get(
        path: '/closing-doc',
        summary: 'Список закрывающих документов по клиенту',
        tags: ['Платежи и закрывающие документы'],
        parameters: [
            new OA\Parameter(
                name: 'email',
                in: 'query',
                description: 'Email клиента',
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
    private function get()
    {
        $customerId = \Yii::$app->request->get('customer_id');
        $email = \Yii::$app->request->get('email');

        if ($email) {
            $customer = Customer::findOne(['email' => $email, 'project_id' => $this->projectId]);
            if ($customer) {
                $customerId = $customer->id;
            } else {
                $this->apiResponse->setError('customer not found for email ' . $email);
                return;
            }
        }

        $models = ClosingDoc::find()
            ->select(['url', 'date_at', 'type_id'])
            ->where(
                [
                    'customer_id' => $customerId,
                    'project_id' => $this->projectId
                ]
            )
            ->limit(12)
            ->orderBy('date_at DESC')
            ->asArray()
            ->all();

        $result = [];

        foreach ($models as $model) {
            $result[] = [
                'type_id' => $model['type_id'],
                'type_name' => ArrayHelper::getValue(ClosingDoc::getTypeList(), $model['type_id'], 'Неизвестно'),
                'date_at' => date('Y-m-d', $model['date_at']),
                'url' => $model['url'],
            ];
        }

        $this->apiResponse->data = $result;

    }

    #[OA\Post(
        path: '/closing-doc',
        summary: 'Добавить закрывающий документ',
        tags: ['Платежи и закрывающие документы'],
        parameters: [
            new OA\Parameter(
                name: 'customer_id',
                in: 'query',
                description: 'customer_id',
                required: true,
                schema: new OA\Schema(type: 'interer')
            ),
            new OA\Parameter(
                name: 'type_id',
                in: 'query',
                description: 'Тип документа',
                required: true,
                schema: new OA\Schema(type: 'integer')
            ),
            new OA\Parameter(
                name: 'date_at',
                in: 'query',
                description: 'Дата документа (Y-m-d)',
                required: true,
                schema: new OA\Schema(type: 'string')
            ),
            new OA\Parameter(
                name: 'url',
                in: 'query',
                description: 'Ссылка на документ',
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
        $typeId = \Yii::$app->request->getBodyParam('type_id');
        $dateAt = \Yii::$app->request->getBodyParam('date_at');
        $url = \Yii::$app->request->getBodyParam('url');

        if (!$url) {
            $this->apiResponse->setError('url пустой');
            return;
        }

        $customer = Customer::findOne(['id' => $customerId, 'project_id' => $this->projectId]);
        if (!$customer) {
            $customer = Customer::findOne(['external_id' => $customerId, 'project_id' => $this->projectId]);
        }

        if (!$customer) {
            $this->apiResponse->setError('customer не найден');
            return;
        }

        if (is_numeric($dateAt)) {
            $dateAt = (int)$dateAt;
        } else {
            if ($dateAt) {
                $dateAt = DateHelper::formatAsFrom(strtotime($dateAt));
            }
        }

        $hash = md5($url);
        $model = ClosingDoc::findOne(['customer_id' => $customer->id, 'url_hash' => $hash, 'date_at' => $dateAt]);
        if ($model) {
            $msg = 'exists, id = ' . $model->id;
            $this->apiResponse->setError($msg);
        } else {

            $dateTs = DateHelper::formatAsFrom($dateAt);

            $model = new ClosingDoc();
            $model->user_id = $this->userId;
            $model->project_id = $this->projectId;
            $model->customer_id = $customer->id;
            $model->type_id = $typeId;
            $model->url = $url;
            $model->date_at = $dateTs;
            if ($model->save()) {
                $this->apiResponse->data = [
                    'id' => $model->id
                ];
            } else {
                $this->apiResponse->setError($model->errors);
            }
        }
    }

    #[OA\Post(
        path: '/closing-doc/remove-all',
        summary: 'Удалить все закрывающие документы по кастомеру',
        tags: ['Платежи и закрывающие документы'],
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
            ClosingDoc::deleteAll(['customer_id' => $customerId, 'project_id' => $this->projectId]);
        }
        $this->apiResponse->data = 'done';
    }

}