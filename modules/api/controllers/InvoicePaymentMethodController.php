<?php

namespace app\modules\api\controllers;

use app\components\helpers\JsonHelper;
use app\components\helpers\TextHelper;
use app\models\Customer;
use app\models\Doc;
use app\models\DocMacros;
use app\models\DocTemplate;
use app\models\InvoiceLog;
use app\modules\api\components\ApiController;
use Yii;
use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'Платежи и закрывающие документы'
)]
class InvoicePaymentMethodController extends ApiController
{

    #[OA\Post(
        path: '/invoice-payment-method/get-invoice-url',
        summary: 'Получить ссылку на счет для юрлица',
        tags: ['Платежи и закрывающие документы'],
        parameters: [
            new OA\Parameter(
                name: 'doc_template_id',
                in: 'query',
                description: 'ID шаблона счета',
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
                name: 'invoice_product_name',
                in: 'query',
                description: 'Название товара/услуги',
                required: true,
                schema: new OA\Schema(type: 'string')
            ),
            new OA\Parameter(
                name: 'invoice_product_price',
                in: 'query',
                description: 'Стоимость товара/услуги',
                required: true,
                schema: new OA\Schema(type: 'string')
            ),
            new OA\Parameter(
                name: 'invoice_product_count',
                in: 'query',
                description: 'Количество проданных экземпляров',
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
    public function actionGetInvoiceUrl()
    {
        $docTemplateId = TextHelper::trim(Yii::$app->request->getBodyParam('doc_template_id'));
        $email = TextHelper::trim(Yii::$app->request->getBodyParam('email'));
        $invoiceProductName = TextHelper::trim(Yii::$app->request->getBodyParam('invoice_product_name'));
        $invoiceProductPrice = TextHelper::trim(Yii::$app->request->getBodyParam('invoice_product_price'));
        $invoiceProductCount = TextHelper::trim(Yii::$app->request->getBodyParam('invoice_product_count'));

        $amount = $invoiceProductPrice * $invoiceProductCount;
        $amount = (float)$amount;

        if ($amount <= 0) {
            $this->apiResponse->setError('Сумма счета должна быть больше 0:' . $amount);
            return;
        }

        $customer = Customer::findOne(['email' => $email, 'project_id' => $this->projectId]);

        if (!$customer) {
            $this->apiResponse->setError('Кастомер не найден, email = ' . $email);
            return;
        }

        $docTemplate = DocTemplate::findOne(['id' => $docTemplateId, 'project_id' => $this->projectId]);

        if (!$docTemplate) {
            $this->apiResponse->setError('Шаблон документа не найден, id = ' . $docTemplateId);
            return;
        }

        $invoice = new InvoiceLog();
        $invoice->user_id = $this->userId;
        $invoice->project_id = $this->projectId;
        $invoice->customer_id = $customer->id;
        $invoice->payment_type_id = InvoiceLog::PAYMENT_TYPE_INVOICE;
        $invoice->status_id = InvoiceLog::STATUS_ID_NEW;
        $invoice->amount = $amount;
        $invoice->purpose = $invoiceProductName;
        $invoice->hash = $invoice->getHash();
        if ($invoice->save()) {
            $params = DocMacros::buildParams($customer, $invoice, Yii::$app->request->getBodyParams());

            $doc = new Doc();
            $doc->user_id = $this->userId;
            $doc->project_id = $this->projectId;
            $doc->doc_template_id = $docTemplateId;
            $doc->params = JsonHelper::encode($params);
            $doc->view_count = 0;
            if ($doc->save()) {
                $this->apiResponse->data = [
                    'doc_id' => $doc->id,
                    'doc_url' => $doc->getPublicUrl(),
                ];
            } else {
                $this->apiResponse->setError($doc->getErrors());
            }
        } else {
            $this->apiResponse->setError($invoice->getErrors());
        }
    }

    #[OA\Post(
        path: '/invoice-payment-method/get-doc-url',
        summary: 'Получить ссылку на документ для юрлица',
        tags: ['Платежи и закрывающие документы'],
        parameters: [
            new OA\Parameter(
                name: 'doc_template_id',
                in: 'query',
                description: 'ID шаблона документа',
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
    public function actionGetDocUrl()
    {
        $docTemplateId = TextHelper::trim(Yii::$app->request->getBodyParam('doc_template_id'));
        $email = TextHelper::trim(Yii::$app->request->getBodyParam('email'));

        $customer = Customer::findOne(['email' => $email, 'project_id' => $this->projectId]);

        if (!$customer) {
            $this->apiResponse->setError('Кастомер не найден, email = ' . $email);
            return;
        }

        $docTemplate = DocTemplate::findOne(['id' => $docTemplateId, 'project_id' => $this->projectId]);

        if (!$docTemplate) {
            $this->apiResponse->setError('Шаблон документа не найден, id = ' . $docTemplateId);
            return;
        }


        $params = DocMacros::buildParams($customer, null, Yii::$app->request->getBodyParams());

        $doc = new Doc();
        $doc->user_id = $this->userId;
        $doc->project_id = $this->projectId;
        $doc->doc_template_id = $docTemplateId;
        $doc->params = JsonHelper::encode($params);
        $doc->view_count = 0;
        if ($doc->save()) {
            $this->apiResponse->data = [
                'doc_id' => $doc->id,
                'doc_url' => $doc->getPublicUrl(),
            ];
        } else {
            $this->apiResponse->setError($doc->getErrors());
        }
    }
}