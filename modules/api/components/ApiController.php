<?php

/**
 * Created by PhpStorm.
 * User: alekseylaptev
 * Date: 30.05.17
 * Time: 23:31
 */

namespace app\modules\api\components;

use app\components\common\RestController;
use app\models\AccessToken;
use yii\filters\AccessControl;
use yii\filters\auth\CompositeAuth;
use yii\filters\auth\HttpBearerAuth;
use yii\filters\Cors;

/**
 * Class ApiController
 * @package app\modules\api\components
 */
class ApiController extends RestController
{

    public $user;

    public $project;

    public function behaviors()
    {
        $behaviors['corsFilter'] = [
            'class' => Cors::class,
            'cors' => [
                'Origin' => ['http://billing.ru', 'https://billing.ru', 'http://api.billing.ru'],
                'Access-Control-Allow-Methods' => ['GET', 'POST', 'PUT', 'DELETE', 'OPTIONS'],
                'Access-Control-Allow-Headers' => ['*'],
                'Access-Control-Allow-Credentials' => true,
                'Access-Control-Max-Age' => 3600,
            ]
        ];

        $behaviors['authenticator'] = [
            'class' => CompositeAuth::class,
            'authMethods' => [
                HttpBearerAuth::class,
            ],
        ];

        return $behaviors;
    }

    public function init()
    {
        parent::init();
        $authorization = \Yii::$app->request->headers->get('Authorization');
        $model = null;
        if ($authorization) {
            $token = trim(str_replace('Bearer', '', $authorization));
            $model = AccessToken::find()->where(['token' => $token, 'is_active' => 1])->one();
        }
        if ($model) {
            $this->userId = $model->user_id;
            $this->projectId = $model->project_id;
        }
    }

    public function actionTest()
    {
        $this->response->data = 'test';
    }
}