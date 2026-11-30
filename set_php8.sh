#brew tap shivammathur/php
#brew reinstall shivammathur/php/php@8.2
#brew unlink php && brew link php
brew unlink php@7.4 && brew link --overwrite --force shivammathur/php/php@8.2
export PATH="/opt/homebrew/opt/php@8.2/sbin:/opt/homebrew/opt/php@8.2/bin:/opt/homebrew/opt/mysql-client@5.7/bin:/opt/homebrew/bin:/opt/homebrew/sbin:/usr/local/bin:/usr/bin:/bin:/usr/sbin:/sbin"
php -v
