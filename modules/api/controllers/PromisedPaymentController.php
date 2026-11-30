<?php

namespace app\modules\api\controllers;

use app\components\helpers\CurrencyHelper;
use app\components\helpers\DateHelper;
use app\models\Customer;
use app\models\CustomerPromisedPayment;
use app\models\PromisedPayment;
use app\models\Transaction;
use app\modules\api\components\ApiController;
use Yii;
use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'Обещанные платежи',
    description: ''
)]
class PromisedPaymentController extends ApiController
{

    public function actionIndex()
    {
        if (Yii::$app->request->isPost) {
            $this->create();
        }
    }

    #[OA\Post(
        path: '/promised-payment/get-affordable-promised-payment',
        summary: 'Получить доступный обещанный платеж',
        tags: ['Обещанные платежи'],
        parameters: [
            new OA\Parameter(
                name: 'promised_payment_id',
                description: 'ID конфигурации обещанного платежа из ЛК',
                in: 'query',
                required: true,
                schema: new OA\Schema(type: 'integer')
            ),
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
    public function actionGetAffordablePromisedPayment()
    {
        $customerId = \Yii::$app->request->get('customer_id');
        $promisedPaymentId = \Yii::$app->request->get('promised_payment_id');

        $customer = Customer::findOne($customerId);

        $amount = 0;
        $comment = null;
        $isAvailable = false;
        $period = null;

        if ($customer) {
            if ($customer->balance < 0) {
                $amount = ceil(abs($customer->balance) + 10);

                /**
                 * @var $promisedPayment PromisedPayment
                 */
                $promisedPayment = PromisedPayment::findOne(['id' => $promisedPaymentId, 'project_id' => $this->projectId]);
                if (!$promisedPayment) {
                    $this->apiResponse->setError('Настройка для обещанного платежа не найдена');
                    return;
                }

                $period = $promisedPayment->period;
                /**
                 * @var $lastCustomerPromisedPayment CustomerPromisedPayment
                 */
                $lastCustomerPromisedPayment = CustomerPromisedPayment::find()
                    ->where(['customer_id' => $customerId, 'status_id' => CustomerPromisedPayment::STATUS_ID_NEW])
                    ->orderBy(['id' => SORT_DESC])
                    ->one();
                $isAvailable = true;
                if ($lastCustomerPromisedPayment) {
                    $comment = 'Обещанный платеж уже создан ' . DateHelper::formatAsTrace($lastCustomerPromisedPayment->created_at) . ' на сумму ' . CurrencyHelper::formatAsCurrency($lastCustomerPromisedPayment->amount) . ', ожидайте поступления на баланс.';
                    $isAvailable = false;
                }
            } else {
                $comment = 'Баланс положительный';
            }
        } else {
            $this->apiResponse->setError('Клиент не найден');
            return;
        }

        $this->apiResponse->data = [
            'is_available' => $isAvailable,
            'amount' => $amount,
            'period' => $period,
            'comment' => $comment,
        ];
    }

    #[OA\Post(
        path: '/promised-payment',
        summary: 'Зачислить обещанный платеж',
        tags: ['Обещанные платежи'],
        parameters: [
            new OA\Parameter(
                name: 'promised_payment_id',
                description: 'ID конфигурации обещанного платежа из ЛК',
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
                name: 'amount',
                in: 'query',
                description: 'Сумма для зачисления',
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
    private function create()
    {
        $promisedPaymentId = \Yii::$app->request->getBodyParam('promised_payment_id');
        $customerId = \Yii::$app->request->getBodyParam('customer_id');
        $amount = \Yii::$app->request->getBodyParam('amount');

        /**
         * @var $promisedPayment PromisedPayment
         */
        $promisedPayment = PromisedPayment::findOne(['id' => $promisedPaymentId, 'project_id' => $this->projectId]);
        if (!$promisedPayment) {
            $this->apiResponse->setError('Настройка для обещанного платежа не найдена');
            return;
        }

        if ($promisedPayment->amount_min > $amount) {
            $this->apiResponse->setError('Минимальная сумма: ' . $promisedPayment->amount_min);
            return;
        }

        if ($promisedPayment->amount_max < $amount) {
            $this->apiResponse->setError('Максимальная сумма: ' . $promisedPayment->amount_max);
            return;
        }

        /**
         * @var $lastCustomerPromisedPayment CustomerPromisedPayment
         */
        $lastCustomerPromisedPayment = CustomerPromisedPayment::find()
            ->where(['customer_id' => $customerId, 'status_id' => CustomerPromisedPayment::STATUS_ID_NEW])
            ->orderBy(['id' => SORT_DESC])
            ->one();

        if ($promisedPayment->transaction_min_period) {
            if ($lastCustomerPromisedPayment) {
                $diff = time() - $lastCustomerPromisedPayment->created_at;
                if ($diff < $promisedPayment->transaction_min_period) {
                    $this->apiResponse->setError('Минимальный период между платежами: ' . DateHelper::formatAsDuration($promisedPayment->transaction_min_period));
                    return;
                }
            }
        }

        $db = Yii::$app->db;
        $transaction = $db->beginTransaction();

        try {
            $customerPromisedPayment = new CustomerPromisedPayment();
            $customerPromisedPayment->user_id = $this->userId;
            $customerPromisedPayment->project_id = $this->projectId;
            $customerPromisedPayment->customer_id = $customerId;
            $customerPromisedPayment->status_id = CustomerPromisedPayment::STATUS_ID_NEW;
            $customerPromisedPayment->amount = $amount;
            $customerPromisedPayment->expires_at = time() + $promisedPayment->period * 86400;
            if ($customerPromisedPayment->save()) {
                $comment = 'Поступление по обещанному платежу';
                Transaction::addIncome($customerId, Transaction::TYPE_ID_CORRECTION, Transaction::PAYMENT_TYPE_ID_SYSTEM, null, $amount, $comment, null, null, null, $customerPromisedPayment->id);
            }
            $this->apiResponse->data = [
                'id' => $customerPromisedPayment->id
            ];
            $transaction->commit();
        } catch (\Exception $e) {
            $transaction->rollBack();
            $this->apiResponse->setError($e->getMessage());
            Yii::error($e->getMessage(), __METHOD__);
        } catch (\Throwable $e) {
            $this->apiResponse->setError($e->getMessage());
            Yii::error($e->getMessage(), __METHOD__);
            $transaction->rollBack();
        }
    }

}