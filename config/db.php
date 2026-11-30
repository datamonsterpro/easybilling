<?php

$result = [
    'class' => 'yii\db\Connection',
    'dsn' => 'mysql:host=localhost;dbname=billing',
    'username' => 'billing',
    'password' => '',
    'charset' => 'utf8',
    'on afterOpen' => function ($event) {
        $sqls = [
            "SET sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''));",
            "SET time_zone = '+03:00'"
//            "SET sql_mode='NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION'"
        ];
        foreach ($sqls as $sql) {
            $event->sender->createCommand($sql)->execute();
        }
    },

];

return $result;
