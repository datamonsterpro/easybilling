<?php

namespace front\brief;

use app\components\common\AppCodeceptionUnit;
use app\models\Brief;
use app\models\User;
use FrontTester;

/**
 * Class IndexActionTest
 * @package front\brief
 */
class IndexActionTest extends AppCodeceptionUnit
{

    /**
     * @var FrontTester
     */
    protected $tester;

    public function testCommon()
    {
        self::markTestSkipped('С Recaptcha не работает');
        $I = $this->tester;

        $userId = $this->userId;

        $cases = [
            [
                'email' => uniqid() . '@nowhere.com',
                'message' => uniqid(),
                'messenger_type_id' => array_rand(Brief::getMessengerTypesList()),
                'messenger_login' => uniqid(),
            ],
            [
                'email' => '',
                'message' => '',
                'messenger_type_id' => array_rand(Brief::getMessengerTypesList()),
                'messenger_login' => uniqid(),
            ],
        ];

        foreach ([false, true] as $withUser) {

            if($withUser) {
                $user = User::findOne($userId);
                $I->assertInstanceOf(User::class, $user);
                $this->login($user->email, '123456');
            }

            foreach ($cases as $case) {
                $params = [];
                foreach ($case as $param => $value) {
                    $params['Brief[' . $param . ']'] = $value;
                }

                $I->amOnPage('/brief');
                $I->seeResponseCodeIs(200);
                $I->submitForm('#w0', $params);
                $I->seeResponseCodeIs(200);

                $brief = Brief::find()->orderBy(['id' => SORT_DESC])->one();
                $this->assertInstanceOf(Brief::class, $brief);

                foreach (array_keys($case) as $index) {
                    $this->assertEquals($case[$index], $brief->{$index});
                }

                $brief->delete();
            }
        }
    }
}
