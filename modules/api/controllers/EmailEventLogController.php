<?php

namespace app\modules\api\controllers;

use app\components\helpers\TextHelper;
use app\models\EmailEventLog;
use app\modules\api\components\ApiController;
use OpenApi\Attributes as OA;
use Yii;

#[OA\Tag(
    name: 'Email-рассылки',
)]
class EmailEventLogController extends ApiController
{

    #[OA\Post(
        path: '/email-event-log/set-external-task-id',
        summary: 'Задать ID внешнего задания',
        tags: ['Email-рассылки'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'query',
                required: true,
            ),
            new OA\Parameter(
                name: 'external_task_id',
                in: 'query',
                required: true,
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Успешный ответ',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'customers', type: 'json'),
                    ]
                )
            ),
            new OA\Response(response: 401, description: 'Не авторизован'),
        ],
        security: [['bearerAuth' => []]]
    )]
    public function actionSetExternalTaskId()
    {
        $id = Yii::$app->request->getBodyParam('id');
        $externalTaskId = TextHelper::trim(Yii::$app->request->getBodyParam('external_task_id'));

        $model = EmailEventLog::find()
            ->where(
                [
                    'id' => $id,
                    'project_id' => $this->projectId
                ]
            )
            ->one();

        if ($model) {
            $model->external_task_id = $externalTaskId;
            if ($model->save()) {
                $this->apiResponse->data = [
                    'id' => $model->id
                ];
            } else {
                $this->apiResponse->setError($model->errors);
            }
        } else {
            $this->apiResponse->setError('Лог не найден, id = ' . $id);
        }
    }

}