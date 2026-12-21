<?php
/**
 * Created by PhpStorm.
 * User: alekseylaptev
 * Date: 27.05.17
 * Time: 13:39
 */

namespace app\components\common;

use app\models\Project;
use app\models\User;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;

/**
 * Class AppController
 * @package app\components\common
 */
class AppController extends Controller
{
    /** @var int|null */
    protected $userId;

    /** @var int|null */
    protected $projectId;

    /**
     * {@inheritDoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'controllers' => [
                            'site',
                            'error',
                            'legal-data',
                        ],
                        'actions' => [
                            'index',
                        ]
                    ],
                    [
                        'allow' => true,
                        'roles' => ['?'],
                        'controllers' => ['site', 'brief', 'default', 'tg-stat', 'error', 'youtube-video-stat', 'tg-job', 'sitemap', 'api-docs', 'doc', 'email-event'],
                        'actions' => ['login', 'register', 'index', 'recovery', 'reset-password', 'view', 'success', 'rates', 'domains', 'affiliate', 'cold-emails', 'tg-job', 'static', 'pdf', 'unfollow']
                    ],
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                    [
                        'allow' => false,
                        'roles' => ['?'],
                    ]
                ]
            ]
        ];
    }

    /**
     * {@inheritDoc}
     */
    public function init()
    {
        $project = Project::getCurrentProject();
        $this->projectId = $project->id ?? null;
        $this->userId = Yii::$app->user->id;
        parent::init();
    }

    private function loginByToken()
    {
        if (Yii::$app->user->isGuest) {
            $token = Yii::$app->request->get('access-token');
            if ($token) {
                $identity = User::findIdentityByAccessToken($token);
                if ($identity) {
                    Yii::$app->getUser()->login($identity);
                } else {
                    Yii::error('Identity not found for access-token ' . $token, __METHOD__);
                }
            }
        }
    }

}