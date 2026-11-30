<?php
/**
 * Created by PhpStorm.
 * User: aleksey
 * Date: 18.02.19
 * Time: 17:07
 */

namespace app\components\common;

use app\components\helpers\HashHelper;
use app\components\helpers\TestHelper;
use app\models\AccessToken;
use app\models\Customer;
use app\models\CustomerDiscount;
use app\models\CustomerPromisedPayment;
use app\models\Log;
use app\models\Product;
use app\models\ProductDiscount;
use app\models\ProductInstance;
use app\models\Project;
use app\models\PromisedPayment;
use app\models\Rate;
use app\models\Subscription;
use app\models\Transaction;
use app\models\User;
use Codeception\Test\Unit;
use Codeception\Util\HttpCode;

/**
 * Class AppCodeceptionUnit
 * @package app\components\common
 */
class AppCodeceptionUnit extends Unit
{
    /* @var int */
    protected $userId = 11;

    /* @var int */
    protected $projectId = 9;

    /* @var string */
    protected $userEmail = 'test@osintmonster.com';

    /* @var string */
    protected $userPassword = '12345678';

    /* @var User */
    protected $user;

    /* @var Project */
    protected $project;

    protected function _before()
    {
        $this->init();
        parent::_before();
    }

    protected function init()
    {
        $this->user = User::findOne($this->userId);
        $this->project = Project::findOne($this->projectId);
        TestHelper::initFixtures();
        TestHelper::clearData($this->userId, $this->projectId);

        AccessToken::deleteAll(['user_id' => $this->userId]);
        $model = new AccessToken();
        $model->user_id = $this->userId;
        $model->project_id = $this->projectId;
        $model->name = 'test';
        $model->token = HashHelper::getUuid4Hash();
        $model->is_active = 1;

        self::assertTrue($model->save());

        Transaction::deleteAll(['project_id' => $this->projectId]);
        CustomerPromisedPayment::deleteAll(['project_id' => $this->projectId]);
        PromisedPayment::deleteAll(['project_id' => $this->projectId]);
        CustomerDiscount::deleteAll(['project_id' => $this->projectId]);
        Subscription::deleteAll(['project_id' => $this->projectId]);
        ProductDiscount::deleteAll(['project_id' => $this->projectId]);
        ProductInstance::deleteAll(['project_id' => $this->projectId]);
        Rate::deleteAll(['project_id' => $this->projectId]);
        Product::deleteAll(['project_id' => $this->projectId]);
        Customer::deleteAll(['project_id' => $this->projectId]);

        $this->tester->haveHttpHeader('Authorization', 'Bearer ' . $model->token);
    }

    /**
     * Authenticate a user
     * @param string $email
     * @param string $password
     */
    protected function login($email, $password)
    {
        $I = $this->tester;

        $fields = [
            'LoginForm[email]' => $email,
            'LoginForm[password]' => $password
        ];

        $I->amOnPage('/login/');
        $I->seeResponseCodeIs(HttpCode::OK);
        $I->submitForm('#login-form', $fields);
    }

    /**
     * Logout
     */
    protected function logout()
    {
        $I = $this->tester;
        $I->amOnPage('/logout/');
//        $I->seeResponseCodeIs(HttpCode::OK);
    }
}