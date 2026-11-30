#!/usr/bin/env bash

brew tap shivammathur/php
brew reinstall shivammathur/php/php@8.2
brew unlink php && brew link php
brew unlink php@7.4 && brew link --overwrite --force shivammathur/php/php@8.2
export PATH="/opt/homebrew/opt/php@8.2/sbin:/opt/homebrew/opt/php@8.2/bin:/opt/homebrew/opt/mysql-client@5.7/bin:/opt/homebrew/bin:/opt/homebrew/sbin:/usr/local/bin:/usr/bin:/bin:/usr/sbin:/sbin"

codesign --sign "Apache" --force --keychain ~/Library/Keychains/login.keychain-db /opt/homebrew/opt/php@8.2/lib/httpd/modules/libphp.so
codesign -dv --verbose=4 "/opt/homebrew/opt/php@8.2/lib/httpd/modules/libphp.so"

sudo apachectl configtest

php -v


brew services restart php@8.2

brew services start nginx
brew services stop nginx
brew services restart nginx

export PATH="/opt/homebrew/opt/php@8.1/sbin:/opt/homebrew/opt/php@8.1/bin:/opt/homebrew/opt/mysql-client@5.7/bin:/opt/homebrew/bin:/opt/homebrew/sbin:/usr/local/bin:/usr/bin:/bin:/usr/sbin:/sbin"