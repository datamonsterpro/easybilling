<?php
/**
 * Created by PhpStorm.
 * User: aleksey
 * Date: 04.06.17
 * Time: 19:21
 */

namespace app\components\common;

use app\components\ArrayHelper;
use app\components\helpers\JsonHelper;
use app\components\helpers\TimerHelper;
use app\models\ApiRequestLog;
use Yii;
use yii\base\Exception;
use yii\filters\auth\CompositeAuth;
use yii\filters\auth\HttpBearerAuth;
use yii\filters\Cors;
use yii\rest\Controller;
use yii\web\Response;

class RestController extends Controller
{
    /**
     * @var ApiResponse
     */
    protected $apiResponse;

    protected $token;

    protected $projectId;
    protected $userId;

    const ACCESS_TOKEN_PARAM = 'access-token';

    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['contentNegotiator']['formats'] = [
            'application/json' => Response::FORMAT_JSON,
            'text/html' => Response::FORMAT_JSON,
            'text/plain' => Response::FORMAT_JSON,
            'application/octet-stream' => Response::FORMAT_JSON,
        ];
        $behaviors['corsFilter'] = [
            'class' => Cors::class,
            'cors' => [
                'Origin' => ['*'],
                'Access-Control-Request-Method' => ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'HEAD', 'OPTIONS'],
                'Access-Control-Allow-Credentials' => true,
            ]
        ];

        unset($behaviors['rateLimiter']);

        return $behaviors;
    }

    public function init()
    {
        parent::init();
        $this->token = Yii::$app->request->get(self::ACCESS_TOKEN_PARAM);
        $this->apiResponse = new ApiResponse();
        \Yii::$app->user->enableSession = false;
    }

    public function runAction($id, $params = [])
    {
        parent::runAction($id, $params);

        return $this->prepareResponseData();
    }

    /**
     * @return array
     * @throws Exception
     */
    protected function prepareResponseData()
    {
        if (!$this->apiResponse->status) {
            if ($this->apiResponse->has_error) {
                $this->apiResponse->status = 400;
            } else {
                $this->apiResponse->status = 200;
            }
        }

        $this->response->setStatusCode($this->apiResponse->status);

        if (!in_array($this->apiResponse->status, [200, 400, 403, 404, 500])) {
            throw new Exception('Invalid response status, use [200, 400, 403, 404, 500]');
        }

        $this->response->headers->set('Access-Control-Allow-Origin', '*');
        $this->response->headers->set('Access-Control-Allow-Headers', 'Origin, X-Requested-With, Content-Type, Accept, Authorization');


        if ($this->apiResponse->onlyDataAsResponse) {
            $result = $this->apiResponse->data;
        } else {
            $result = [
                'status' => $this->apiResponse->status,
                'has_error' => $this->apiResponse->has_error,
                'message' => $this->apiResponse->message,
                'data' => $this->apiResponse->data
            ];

            if ($this->apiResponse->status !== 200) {
                $result['debug'] = [
                    'project_id' => $this->projectId,
                    'post' => Yii::$app->request->post(),
                    'raw' => Yii::$app->request->getBodyParams()
                ];
            }
        }

        $bodyParams = Yii::$app->request->getBodyParams();
        $customerId = ArrayHelper::getValue($bodyParams, 'customer_id');
        if ($customerId) {
            $customerId = (int)$customerId;
        }

        $log = new ApiRequestLog();
        $log->user_id = $this->projectId;
        $log->project_id = $this->projectId;
        $log->customer_id = $customerId;
        $log->headers = JsonHelper::encode(Yii::$app->request->getHeaders()->toArray());
        $log->url = Yii::$app->request->absoluteUrl;
        $log->body = JsonHelper::encode($bodyParams);
        $log->ip = Yii::$app->request->userIP;
        $log->http_code = $this->apiResponse->status;
        $log->duration = TimerHelper::endGlobal();
        $log->save();

        return $result;
    }

    public function beforeAction($action)
    {
//        Yii::beginProfile('my-query');
        $this->enableCsrfValidation = false;
        return parent::beforeAction($action);
    }

    public function afterAction($action, $result)
    {
        parent::afterAction($action, $result);
//        Yii::endProfile('my-query');
    }
}