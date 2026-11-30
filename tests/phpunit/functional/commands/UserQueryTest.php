<?php

namespace phpunit\functional\commands;

use app\components\common\AppTestCase;
use app\components\helpers\ConsoleHelper;
use app\models\Log;
use app\models\UserQuery;

class UserQueryTest extends AppTestCase
{

    public function testCommon()
    {
        UserQuery::deleteAll(['user_id' => $this->userId]);
        Log::deleteAll();
        self::assertEquals(0, UserQuery::find()->where(['user_id' => $this->userId])->count());

        $cases = [
            [
                'title_contain_text' => 'iiko,\sайко,\sиико',
                'description_contain_text' => 'iiko,\sайко,\sиико',
                'keywords_contain_text' => 'iiko,\sайко,\sиико',
                'last_parsed_count' => 131
            ]
        ];

        foreach ($cases as $key => $case) {
            $query = new UserQuery();
            $query->name = 'test_' . $key;
            $query->user_id = $this->userId;
            $query->load($case, '');
            self::assertTrue($query->save());

            ConsoleHelper::yiiCommand('user-query/process ' . $query->id . ' 1 1000');
            self::assertEquals(0, Log::find()->count());

            /**
             * @var $query UserQuery
             */
            $query = UserQuery::find()->where(['id' => $query->id])->one();
            self::assertEquals($case['last_parsed_count'], $query->last_parsed_count);
        }
    }

}