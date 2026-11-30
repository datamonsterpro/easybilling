<?php

namespace phpunit\helpers;

use app\components\common\AppTestCase;
use app\components\helpers\ParserHelper;

class ParserHelperTest extends AppTestCase
{
    public function testClearEmail()
    {
        $cases = [
            [
                'value' => '363-30-29platform@casestudio.ru',
                'result' => 'platform@casestudio.ru'
            ],
            [
                'value' => '3+7-495-241-01-18mailbox@fastkore.ru',
                'result' => 'mailbox@fastkore.ru'
            ],
            [
                'value' => '136-07-38info@bettydress.ru',
                'result' => 'info@bettydress.ru'
            ],
            [
                'value' => 'info6123n@gmail.com',
                'result' => 'info6123n@gmail.com'
            ],
            [
                'value' => '77body.funk@mail.ru',
                'result' => 'body.funk@mail.ru'
            ],
            [
                'value' => '249-60-25sales@fancyarmor.ru121351',
                'result' => 'sales@fancyarmor.ru'
            ],
            [
                'value' => '23apdesignfashion20@gmail.com',
                'result' => 'apdesignfashion20@gmail.com'
            ],
            [
                'value' => '+79653246797alila.office@yandex.ru',
                'result' => 'alila.office@yandex.ru'
            ],
            [
                'value' => '008-64-91info@keyem.ru',
                'result' => 'info@keyem.ru'
            ],
            [
                'value' => 'info@parola-vintage.ruINSTAGRAMWhatsAppTelegram',
                'result' => 'info@parola-vintage.ru'
            ],
            [
                'value' => '917-517-58-17info@moda-xxl.ru',
                'result' => 'info@moda-xxl.ru'
            ],
            [
                'value' => '3+7-495-241-01-18',
                'result' => null
            ]
        ];

        foreach ($cases as $case) {
            self::assertEquals(ParserHelper::clearEmail($case['value']), $case['result']);
        }
    }

    public function testClearEmaiList()
    {
        $cases = [
            [
                'value' => '363-30-29platform@casestudio.ru,info@bettydress.ru',
                'result' => 'platform@casestudio.ru,info@bettydress.ru'
            ],
            [
                'value' => 'a@casestudio.ru,b@bettydress.ru',
                'result' => 'a@casestudio.ru,b@bettydress.ru'
            ],
            [
                'value' => 'a@casestudio.ru    ,     b@bettydress.ru',
                'result' => 'a@casestudio.ru,b@bettydress.ru'
            ],
            [
                'value' => '3+7-495-241-01-18,b@bettydress.ru',
                'result' => 'b@bettydress.ru'
            ],
            [
                'value' => null,
                'result' => null
            ],
        ];

        foreach ($cases as $case) {
            self::assertEquals(ParserHelper::clearEmailList($case['value']), $case['result']);
        }
    }
}