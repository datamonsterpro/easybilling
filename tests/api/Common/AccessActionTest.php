<?php

namespace api\Common;

use app\components\common\AppCodeceptionUnit;
use app\components\helpers\HashHelper;
use app\models\AccessToken;

class AccessActionTest extends AppCodeceptionUnit
{
    protected $tester;

    public function testCommon()
    {
        AccessToken::deleteAll();

        self::assertEquals(0, AccessToken::find()->count());

        $I = $this->tester;
        $I->sendPost('/');
        $I->seeResponseCodeIs(401);
        $I->seeResponseIsJson();

        $model = new AccessToken();
        $model->user_id = $this->userId;
        $model->project_id = $this->projectId;
        $model->name = 'test';
        $model->token = HashHelper::getUuid4Hash();
        $model->is_active = 0;

        self::assertTrue($model->save());

        $I->haveHttpHeader('Authorization', 'Bearer ' . $model->token);
        $I->sendPost('/');
        $I->seeResponseCodeIs(401);
        $I->seeResponseIsJson();

        $model->is_active = 1;

        self::assertTrue($model->save());

        $I->haveHttpHeader('Authorization', 'Bearer ' . $model->token);
        $I->sendPost('/');
        $I->seeResponseCodeIs(200);
        $I->seeResponseIsJson();
    }
}