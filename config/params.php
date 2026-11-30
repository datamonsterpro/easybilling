<?php

return [
    'isProduction' => true,
    'host' => '',
    'apiHost' => '',
    'staticHost' => '',
    'devHosts' => [
        'billing.ru',
        'api.billing.ru',
    ],
    'ticketEmail' => 'alex@umstat.com',
    'senderEmail' => 'noreply@example.com',
    'accountingEmail' => 'accounting@utmstat.com',
    'senderName' => 'Example.com mailer',
    'tgChannel' => 'https://t.me/serial_saas',
    'bsVersion' => 5,
    //договор
    'contract' => [
        'date' => '2019-06-01 00:00:00'
    ],
    'images' => [
        'signature_small' => 'https://sun9-66.userapi.com/impg/MxYdzZoGF6-rDGwV_V5XX4BO_DhofnrbI2crAw/WpgKtu1EzfU.jpg?size=72x37&quality=95&sign=ae7dbd894007b1d4da306db57da5dddc&type=album',
        'stamp' => 'https://sun9-12.userapi.com/impg/_Q4_lWmc8VaQ9p_blqpwEMHpz3tQq0Sd2RIyoA/f6P3E2n9shE.jpg?size=161x160&quality=95&sign=1d6930b70d08c1969c4d4a7d0e61f1ef&type=album'
    ],
    'phones' => [
        'label' => '8 (800) 123-45-67',
        'raw' => '+78001234567'
    ],
    'adminsEmail' => [
        'admin@osintmonster.com',
        'utmstat.com@gmail.com',
        'test@osintmonster.com'
    ],
    'supportEmail' => [
        'admin@osintmonster.com',
        'utmstat.com@gmail.com',
        'gubanov.dmitry.e@gmail.com'
    ],
    'credentials' => require(__DIR__ . '/credentials.php'),
    'testCredentials' => require(__DIR__ . '/test_credentials.php')
];
