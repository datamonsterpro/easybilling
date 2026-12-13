#!/usr/bin/env bash

./yii deploy/pre-processing
git reset --hard HEAD
git checkout main
git pull
chmod 777 yii
chmod -R 777 web/images
./yii migrate --interactive=0
rm -rf runtime/*
COMPOSER_ALLOW_SUPERUSER=1 composer install -vvv
sudo ps aux | grep yii | awk '{print $2}' | xargs kill -9
./yii deploy/post-processing
./yii minify
chmod -R 777 web/images
chown -R www-data:www-data runtime
chown -R www-data:www-data web/assets
chmod -R 777 runtime
chmod -R 777 web/assets
