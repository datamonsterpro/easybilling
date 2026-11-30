<?php

namespace app\modules\api\controllers;

use app\components\helpers\JsonHelper;
use app\components\helpers\TextHelper;
use app\components\helpers\UrlHelper;
use app\models\Click;
use app\models\Customer;
use app\modules\api\components\ApiController;
use OpenApi\Attributes as OA;
use Yii;

#[OA\Tag(
    name: 'Клики'
)]
class ClickController extends ApiController
{

    public function actionSend()
    {
        $customerId = (int)Yii::$app->request->getBodyParam('customer_id');
        $url = TextHelper::trim(Yii::$app->request->getBodyParam('url'));

        if (!TextHelper::hasText($url, 'http')) {
            $this->apiResponse->setError('Некорректный url');
            return;
        }

        $customer = Customer::findOne(['id' => $customerId, 'project_id' => $this->projectId]);

        if (!$customer) {
            $customer = Customer::findOne(['external_id' => $customerId, 'project_id' => $this->projectId]);
        }

        if (!$customer) {
            $this->apiResponse->setError('Клиент с customer_id ' . $customerId . ' не найден');
            return;
        }

        $model = new Click();
        $model->user_id = $this->userId;
        $model->project_id = $this->projectId;
        $model->customer_id = $customerId;
        $model->domain = UrlHelper::getDomain($url);
        $model->path = UrlHelper::getPath($url);
        $model->params = JsonHelper::encode(UrlHelper::getParams($url));
        $model->module = UrlHelper::getModule($url);
        $model->controller = UrlHelper::getController($url);
        $model->action = UrlHelper::getAction($url);

        if ($model->save()) {
            $this->apiResponse->data = [
                'id' => $model->id
            ];
        } else {
            $this->apiResponse->setError($model->errors);
        }
    }

}