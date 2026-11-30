<?php

namespace phpunit\functional\helpers;

use app\components\common\AppTestCase;
use app\components\helpers\EmailHelper;

class EmailHelperTest extends AppTestCase
{

    public function testCommon()
    {
        $cases = [
            [
                'value' => '128vodokanal@volwater.ru',
                'result' => 'vodokanal@volwater.ru'
            ]
        ];

        foreach ($cases as $case) {
            self::assertEquals(EmailHelper::normalize($case['value']), $case['result']);
        }
    }

}