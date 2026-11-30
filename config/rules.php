<?php

$apiRules = [];

$uuidRegExp = '[0-9a-fA-F]{8}\-[0-9a-fA-F]{4}\-[0-9a-fA-F]{4}\-[0-9a-fA-F]{4}\-[0-9a-fA-F]{12}';

$apiDomains = [
    'api.billing.ru',
    'api.easybilling.pro',
];

foreach ($apiDomains as $domain) {
    $domainRules = [
        '//' . $domain => '/api',
        '//' . $domain . '/<controller:[a-z0-9\-]+>/<action:[a-z0-9\-]+>/' => 'api/<controller>/<action>',
        '//' . $domain . '/<controller:[a-z0-9\-]+>' => 'api/<controller>',

    ];
    foreach ($domainRules as $key => $value) {
        $apiRules[$key] = $value;
    }
}


$commonRules = [
    '/sitemap.xml' => 'sitemap/index',
    '/rates' => 'site/rates',
    '/check' => 'site/check',
    '/domains' => 'site/domains',
    '/affiliate' => 'site/affiliate',
    '/register' => 'site/register',
    '/cold-emails' => 'site/cold-emails',
    '/login' => 'site/login',
    '/logout' => 'site/logout',
    '/recovery' => 'site/recovery',
    '/reset-password/<hash:' . $uuidRegExp . '>/' => 'site/reset-password',
    '/user-query/demo/<hash:' . $uuidRegExp . '>/' => 'user-query/demo',
    '/user-query/buy/<hash:' . $uuidRegExp . '>/' => 'user-query/buy',
    '/doc/<hash:' . $uuidRegExp . '>.pdf/' => 'doc/pdf',
    '/domain/<url:[a-z0-9\-\.]+>/' => '/domain/site/view',
    '/sitemap_tg_job.xml' => 'sitemap/tg-job',
    '/sitemap_static.xml' => 'sitemap/static',
];

return array_merge($commonRules, $apiRules);