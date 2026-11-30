<?php

namespace app\controllers;

use app\components\common\AppController;
use app\components\helpers\AppHelper;
use app\components\helpers\CookieHelper;
use app\components\helpers\DeviceDetectorHelper;
use app\components\helpers\SeoHelper;
use app\models\LoginForm;
use app\models\Project;
use app\models\RecoveryForm;
use app\models\RegistrationForm;
use app\models\User;
use Yii;
use yii\web\Response;

/**
 * Class SiteController
 * @package app\controllers
 */
class SiteController extends AppController
{
    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
        ];
    }


    /**
     * Displays homepage.
     * @return string
     */
    public function actionIndex()
    {
        if (Yii::$app->user->isGuest) {
            $this->layout = 'guest';
        }
        $view = 'index';
        return $this->render($view);
    }


    public function actionRates()
    {
        SeoHelper::setTitle(Yii::$app->name . ' - тарифы');
        SeoHelper::setDescription('Делайте любое количество выгрузок за фиксированную цену.');
        return $this->render('rates');
    }

    public function actionDomains()
    {
        SeoHelper::setTitle(Yii::$app->name . ' - тарифы');
        SeoHelper::setDescription('Делайте любое количество выгрузок за фиксированную цену.');
        return $this->render('domains');
    }

    public function actionColdEmails()
    {
        $title = 'Сделаем холодную рассылку по базе email для B2B';
        $description = 'Мы знаем как собрать базу email ваших потенциальных клиентов и грамотно настроить автоматические холодные рассылки';
        SeoHelper::setTitle($title);
        SeoHelper::setDescription($description);
        return $this->render('cold-emails', ['title' => $title, 'description' => $description]);
    }

    public function actionAffiliate()
    {
        SeoHelper::setTitle(Yii::$app->name . ' - партнерка');
        SeoHelper::setDescription('Платим 35% с продаж.');
        return $this->render('affiliate');
    }

    /**
     * Login action.
     * @return Response|string
     */
    public function actionLogin()
    {
        $this->layout = 'blank';

        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $passwordReset = Yii::$app->request->get('password-reset');

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack('/');
        }

        $model->password = '';
        return $this->render('login', [
            'model' => $model,
            'passwordReset' => $passwordReset
        ]);
    }

    /**
     * Register action.
     * @return Response|string
     */
    public function actionRegister()
    {
        $this->layout = 'blank';

        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new RegistrationForm();
        if ($model->load(Yii::$app->request->post()) && $model->register()) {
            $user = User::findByUsername($model->email);

            if ($user) {
                if (!Yii::$app->user->login($user, 30 * 60)) {
                    var_dump($user);
                    die('Не удалось залониниться');
                }
            }
            return $this->redirect('/?new_user=1');
        }

        return $this->render('register', [
            'model' => $model,
        ]);
    }

    /**
     * Recovery action.
     * @return Response|string
     */
    public function actionRecovery()
    {
        $this->layout = 'blank';

        $success = Yii::$app->request->get('success');

        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new RecoveryForm();
        $model->setScenario(RecoveryForm::SCENARIO_REQUEST);
        if ($model->load(Yii::$app->request->post()) && $model->sendRecoveryMessage()) {
            return $this->redirect('/recovery/?success=1');
        }

        return $this->render('recovery', [
            'model' => $model,
            'success' => $success
        ]);
    }

    /**
     * Reset password action.
     * @return Response|string
     */
    public function actionResetPassword($hash)
    {
        $this->layout = 'blank';

        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $user = User::find()->andWhere(['recovery_token' => $hash])
            ->andWhere(['>=', 'recovery_sent_at', time() - 86400])
            ->one();

        $tokenFailure = false;


        if (!$user) {
            $tokenFailure = true;
        }

        $model = new RecoveryForm();
        $model->setScenario(RecoveryForm::SCENARIO_RESET);
        if ($model->load(Yii::$app->request->post()) && $model->resetPassword($user)) {
            return $this->redirect('/login/?password-reset=1');
        }

        return $this->render('reset-password', [
            'model' => $model,
            'tokenFailure' => $tokenFailure
        ]);
    }


    /**
     * Logout action.
     * @return Response
     */
    public function actionLogout()
    {
        $accessToken = CookieHelper::get(User::COOKIE_OWNER_NAME);
        if ($accessToken) {
            $user = User::findOne(['access_token' => $accessToken]);
            if ($user) {
                CookieHelper::delete(User::COOKIE_OWNER_NAME);
                CookieHelper::set(Project::COOKIE_CURRENT_PROJECT, 0);
                $identity = User::findByUsername($user->email);
                Yii::$app->getUser()->login($identity, 3600 * 24 * 30);
            }
            return $this->goHome();
        }

        Yii::$app->user->logout();
        CookieHelper::set(Project::COOKIE_CURRENT_PROJECT, 0);
        return $this->goHome();
    }

    public function actionTest()
    {
        die(__METHOD__);
    }

    /**
     * Perform a check
     * @return string
     */
    public function actionCheck()
    {
        AppHelper::check();
        die("ok");
    }
}
