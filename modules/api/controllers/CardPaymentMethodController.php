<?php

namespace app\modules\api\controllers;

use app\components\helpers\TextHelper;
use app\models\CardPaymentMethod;
use app\models\Customer;
use app\models\InvoiceLog;
use app\modules\api\components\ApiController;
use Yii;
use YooKassa\Client;
use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'Платежи и закрывающие документы'
)]
class CardPaymentMethodController extends ApiController
{

    public function actionIndex()
    {
        if (Yii::$app->request->isGet) {
            $this->getList();
        }
    }

    #[OA\Get(
        path: '/card-payment-method',
        summary: 'Список способов оплат картами',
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
        $models = CardPaymentMethod::find()
            ->select(['id', 'name'])
            ->where(['project_id' => $this->projectId])
            ->asArray()
            ->all();

        $this->apiResponse->data = $models;
    }

    #[OA\Post(
        path: '/card-payment-method/get-payment-url',
        summary: 'Получить ссылку на оплату картой',
        tags: ['Платежи и закрывающие документы'],
        parameters: [
            new OA\Parameter(
                name: 'payment_method_id',
                in: 'query',
                description: 'ID метода платежа',
                required: true,
                schema: new OA\Schema(type: 'string')
            ),
            new OA\Parameter(
                name: 'email',
                in: 'query',
                description: 'Email клиента',
                required: true,
                schema: new OA\Schema(type: 'string')
            ),
            new OA\Parameter(
                name: 'amount',
                in: 'query',
                description: 'Сумма платежа',
                required: true,
                schema: new OA\Schema(type: 'integer')
            ),
            new OA\Parameter(
                name: 'purpose',
                in: 'query',
                description: 'Название услуги',
                required: true,
                schema: new OA\Schema(type: 'string')
            ),
            new OA\Parameter(
                name: 'save_payment_method',
                in: 'query',
                description: 'Сохранить способ оплаты',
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
    public function actionGetPaymentUrl()
    {
        $paymentMethodId = TextHelper::trim(Yii::$app->request->getBodyParam('payment_method_id'));
        $email = TextHelper::trim(Yii::$app->request->getBodyParam('email'));
        $amount = TextHelper::trim(Yii::$app->request->getBodyParam('amount'));
        $purpose = TextHelper::trim(Yii::$app->request->getBodyParam('purpose'));
        $savePaymentMethod = TextHelper::trim(Yii::$app->request->getBodyParam('save_payment_method'));

        $customer = Customer::findOne(['email' => $email, 'project_id' => $this->projectId]);

        if (!$customer) {
            $this->apiResponse->setError('Кастомер не найден, email = ' . $email);
            return;
        }

        $cardPaymentMethod = CardPaymentMethod::findOne(['id' => $paymentMethodId, 'project_id' => $this->projectId]);

        if (!$cardPaymentMethod) {
            $this->apiResponse->setError('Платежный метод не найден, id = ' . $paymentMethodId);
            return;
        }

        $invoice = new InvoiceLog();
        $invoice->user_id = $this->userId;
        $invoice->project_id = $this->projectId;
        $invoice->customer_id = $customer->id;
        $invoice->payment_type_id = InvoiceLog::PAYMENT_TYPE_CARD;
        $invoice->payment_method_id = $paymentMethodId;
        $invoice->status_id = InvoiceLog::STATUS_ID_NEW;
        $invoice->amount = $amount;
        $invoice->purpose = $purpose;
        $invoice->hash = $invoice->getHash();
        if ($invoice->save()) {
            $params = [
                'amount' => [
                    'value' => $amount,
                    'currency' => $cardPaymentMethod->currency,
                ],
                'receipt' => [
                    'customer' => [
                        'email' => $customer->email,
                    ],
                    'items' => [
                        [
                            'description' => $purpose,
                            'amount' => [
                                'value' => $amount,
                                'currency' => $cardPaymentMethod->currency
                            ],
                            'vat_code' => 1,
                            'quantity' => 1
                        ]
                    ]
                ],
                'metadata' => [
                    'customer_id' => $customer->id,
                    'invoice_id' => $invoice->id,
                ],
                'merchant_customer_id' => $customer->id,
                'confirmation' => [
                    'type' => 'redirect',
                    'return_url' => $cardPaymentMethod->redirect_url,
                ],
                'capture' => true,
                'description' => $customer->id . '_' . $invoice->id
            ];

            if ($savePaymentMethod) {
                $params['save_payment_method'] = true;
                $params['payment_method_data'] = [
                    'type' => 'bank_card'
                ];
            }
            $client = new Client();
            $client->setAuth($cardPaymentMethod->shop_id, $cardPaymentMethod->token);
            $payment = $client->createPayment(
                $params,
                uniqid('', true)
            );
            if ($payment) {
                $url = $payment->getConfirmation()->getConfirmationUrl();
                if ($url) {
                    $this->apiResponse->data = [
                        'customer_id' => $customer->id,
                        'invoice_id' => $invoice->id,
                        'payment_url' => $url
                    ];
                    InvoiceLog::updateAll(['payment_url' => $url], ['id' => $invoice->id]);
                } else {
                    $this->apiResponse->setError('Не удалось получить платежную ссылку');
                }
            } else {
                $this->apiResponse->setError('Не удалось создать платеж');
            }
        } else {
            $this->apiResponse->setError($invoice->errors);
        }
    }

}