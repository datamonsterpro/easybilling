<?php

namespace app\modules\api\controllers;

use app\models\Customer;
use app\models\EmailEvent;
use app\models\EmailEventUnfollowed;
use app\modules\api\components\ApiPublicController;

use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'Email-рассылки',
)]
class EmailEventController extends ApiPublicController
{

    #[OA\Get(
        path: '/email-event/unfollow',
        summary: 'Отписать кастомера от события рассылки',
        tags: ['Email-рассылки'],
        parameters: [
            new OA\Parameter(
                name: 'customer_hash',
                in: 'query',
                description: 'Hash кастомера',
                required: true,
                schema: new OA\Schema(type: 'string'),
            ),
            new OA\Parameter(
                name: 'event_id',
                in: 'query',
                description: 'ID события',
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
            )
        ]
    )]
    public function actionUnfollow()
    {
        $eventId = $this->request->get('event_id');
        $customerHash = $this->request->get('customer_hash');

        $customer = Customer::findOne(['hash' => $customerHash]);

        if (!$customer) {
            $this->apiResponse->setError('Customer not found for hash: ' . $customerHash);
            return;
        }

        $projectId = $customer->project_id;

        $event = EmailEvent::findOne(['id' => $eventId, 'project_id' => $projectId]);

        if (!$event) {
            $this->apiResponse->setError('Event not found for id: ' . $eventId);
            return;
        }

        $model = EmailEventUnfollowed::findOne(['project_id' => $projectId, 'event_id' => $eventId, 'customer_id' => $customer->id]);
        if (!$model) {
            $model = new EmailEventUnfollowed();
            $model->user_id = $customer->id;
            $model->project_id = $projectId;
            $model->customer_id = $customer->id;
            $model->event_id = $eventId;
            $model->save();
        }
        $this->apiResponse->data = [
            'id' => $model->id,
            'message' => 'Клиент ' . $customer->id . ' отписан от рассылки на событие "' . $event->name.'"',
        ];
    }

}