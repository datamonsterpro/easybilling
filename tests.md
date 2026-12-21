#codeception

```bash
php vendor/bin/codecept run tests/api/Transaction/IndexActionTest.php --debug
php vendor/bin/codecept run tests/api/Rate/IndexActionTest.php --debug
php vendor/bin/codecept run tests/api/_bootstrap.php --debug
php vendor/bin/codecept run tests/api/PromisedPayment/IndexActionTest.php --debug
php vendor/bin/codecept run tests/api/EmailEventLog/IndexActionTest.php --debug
php vendor/bin/codecept run tests/api/CardPaymentMethod/IndexActionTest.php --debug
php vendor/bin/codecept run tests/api/Processing/SubscriptionsTest.php --debug
php vendor/bin/codecept run tests/api/Processing/CalcBalanceTest.php --debug
php vendor/bin/codecept run tests/api/Processing/PromisedPaymentTest.php --debug
php vendor/bin/codecept run tests/api/Processing/ProductDiscountTestTest.php --debug
php vendor/bin/codecept run tests/api/PaymentFormMethod/IndexActionTest.php --debug
php vendor/bin/codecept run tests/api/Click/IndexActionTest.php --debug
php vendor/bin/codecept run tests/api/EmailEvent/IndexActionTest.php --debug
php vendor/bin/codecept run tests/api/Product/IndexActionTest.php --debug
php vendor/bin/codecept run tests/api/Discount/IndexActionTest.php --debug
php vendor/bin/codecept run tests/api/Subscription/IndexActionTest.php --debug
php vendor/bin/codecept run tests/api/Common/AccessActionTest.php --debug
php vendor/bin/codecept run tests/api/Common/IndexActionTest.php --debug
php vendor/bin/codecept run tests/api/ClosingDoc/IndexActionTest.php --debug
php vendor/bin/codecept run tests/api/InvocePaymentMethod/IndexActionTest.php --debug
php vendor/bin/codecept run tests/api/Account/IndexActionTest.php --debug
php vendor/bin/codecept run tests/api/ProductInstance/IndexActionTest.php --debug
php vendor/bin/codecept run tests/api/Customer/IndexActionTest.php --debug
php vendor/bin/codecept run tests/front/_bootstrap.php --debug
php vendor/bin/codecept run tests/front/common/IndexActionTest.php --debug
php vendor/bin/codecept run tests/front/brief/IndexActionTest.php --debug
```

#phpunit

```bash
php vendor/bin/phpunit --configuration=tests/phpunit/phpunit.xml tests/phpunit/functional/commands/UserQueryTest.php --debug
php vendor/bin/phpunit --configuration=tests/phpunit/phpunit.xml tests/phpunit/functional/commands/MonitoringTest.php --debug
php vendor/bin/phpunit --configuration=tests/phpunit/phpunit.xml tests/phpunit/functional/helpers/ParserHelperTest.php --debug
php vendor/bin/phpunit --configuration=tests/phpunit/phpunit.xml tests/phpunit/functional/helpers/EmailHelperTest.php --debug
```
