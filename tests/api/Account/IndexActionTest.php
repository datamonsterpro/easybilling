<?php

namespace api\Account;

use app\components\common\AppCodeceptionUnit;
use app\components\helpers\JsonHelper;
use app\models\Customer;
use app\models\TgstatPost;

/**
 * Class IndexActionTest
 * @package api\Common
 */
class IndexActionTest extends AppCodeceptionUnit
{
    /**
     * @var \ApiTester
     */
    protected $tester;

    public function testCommon()
    {
        $I = $this->tester;

        $I->sendGet('/account/check');
        $I->seeResponseCodeIs(200);
        $I->seeResponseIsJson();
    }

}