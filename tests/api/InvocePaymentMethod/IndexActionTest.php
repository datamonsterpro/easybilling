<?php

namespace api\InvocePaymentMethod;

use app\components\ArrayHelper;
use app\components\common\AppCodeceptionUnit;
use app\components\helpers\HashHelper;
use app\components\helpers\JsonHelper;
use app\models\CardPaymentMethod;
use app\models\Customer;
use app\models\DocMacros;
use app\models\DocTemplate;
use app\models\InvoiceLog;
use app\models\Product;
use app\models\Rate;
use app\models\Doc;


/**
 * Class IndexActionTest
 * @package api\Common
 */
class IndexActionTest extends AppCodeceptionUnit
{
    /**
     * @var \ApiTester
     */
    protected $tester;

    public function testInvoice()
    {
        $I = $this->tester;

        Customer::deleteAll(['project_id' => $this->projectId]);
        InvoiceLog::deleteAll(['project_id' => $this->projectId]);
        DocMacros::deleteAll(['project_id' => $this->projectId]);
        DocTemplate::deleteAll(['project_id' => $this->projectId]);
        Doc::deleteAll(['project_id' => $this->projectId]);
        CardPaymentMethod::deleteAll(['project_id' => $this->projectId]);

        self::assertEquals(0, Customer::find()->where(['project_id' => $this->projectId])->count());
        self::assertEquals(0, InvoiceLog::find()->where(['project_id' => $this->projectId])->count());
        self::assertEquals(0, CardPaymentMethod::find()->where(['project_id' => $this->projectId])->count());

        $cases = [
            [
                'params' => [
                    'email' => 'test1@billing.ru',
                    'phone' => '7999000001',
                ],
                'code' => 200
            ],
        ];

        foreach ($cases as $case) {
            $params = $case['params'];

            $I->sendPost('/customer', $params);
            $I->seeResponseCodeIs($case['code']);
            $I->seeResponseIsJson();


            if ($case['code'] === 200) {
                $id = $I->grabDataFromResponseByJsonPath('data.id')[0];
                $customer = Customer::findOne(['id' => $id, 'project_id' => $this->projectId]);
                self::assertEquals($id, $customer->id);
                self::assertTrue($customer->day_created_at > 100000);
//            self::assertTrue($customer->week_created_at > 0);
                self::assertTrue($customer->month_created_at > 100000);
                self::assertTrue($customer->year_created_at > 100000);
            }

        }

        $products = [
            [
                'name' => 'product_base',
                'purchase_type' => Product::PURCHASE_TYPE_SUBSCRIPTION,
                'is_auto_create_instance' => 1,
                'free_period' => 7
            ],
            [
                'name' => 'product_phone',
                'purchase_type' => Product::PURCHASE_TYPE_SUBSCRIPTION,
                'is_auto_create_instance' => 0,
                'free_period' => 14
            ]
        ];

        $rates = [
            [
                'name' => 't_1000',
                'cost' => 1000
            ],
            [
                'name' => 't_2000',
                'cost' => 2000
            ]
        ];

        foreach ($products as $product) {
            $model = new Product();
            $model->user_id = $this->userId;
            $model->project_id = $this->projectId;
            $model->is_auto_create_instance = $product['is_auto_create_instance'];
            $model->name = $product['name'];
            $model->code = HashHelper::getUuid4Hash();
            $model->is_active = 1;
            $model->purchase_type = $product['purchase_type'];
            $model->free_period = $product['free_period'];
            self::assertTrue($model->save());

            foreach ($rates as $key => $rate) {
                $modelRate = new Rate();
                $modelRate->user_id = $this->userId;
                $modelRate->project_id = $this->projectId;
                $modelRate->is_active = 1;
                $modelRate->is_hidden = 0;
                $modelRate->payment_period = 31;
                $modelRate->is_default = $key === 0 ? 1 : 0;
                $modelRate->code = HashHelper::getUuid4Hash();
                $modelRate->name = $product['name'] . '_' . $rate['name'];
                $modelRate->cost = $rate['cost'];
                $modelRate->product_id = $model->id;
                $modelRate->save();
                self::assertTrue($modelRate->save());
            }
        }

        $docTemplate = new DocTemplate();
        $docTemplate->user_id = $this->userId;
        $docTemplate->project_id = $this->projectId;
        $docTemplate->filename_template = 'filename_template';
        $docTemplate->name = 'Счет';
        $docTemplate->type_id = 1;
        $docTemplate->content = $this->getContent();
        $docTemplate->page_size = 'A4';
        $docTemplate->save();

        self::assertTrue($docTemplate->save());

        $macroslist = [
            'accounting_email' => 'Email бухгалтерии',
            'accounting_phone' => 'Телефон бухгалтерии',
            'contractor_company_name' => 'Название компании исполнителя',
            'contractor_bank_name' => 'Название банка исполнителя',
            'contractor_bank_bik' => 'БИК банка исполнителя',
            'contractor_bank_ks' => 'К/С банка исполнителя',
            'contractor_bank_rs' => 'Р/С банка исполнителя',
            'contractor_inn' => 'ИНН исполнителя',
            'contractor_kpp' => 'КПП исполнителя',
            'contractor_full_name' => 'ФИО ответственного лица',
            'contractor_position' => 'Должность ответственного лица (директор)',
            'contractor_image_signature' => 'https://sun9-66.userapi.com/impg/MxYdzZoGF6-rDGwV_V5XX4BO_DhofnrbI2crAw/WpgKtu1EzfU.jpg?size=72x37&quality=95&sign=ae7dbd894007b1d4da306db57da5dddc&type=album',
            'contractor_image_stamp' => 'https://sun9-12.userapi.com/impg/_Q4_lWmc8VaQ9p_blqpwEMHpz3tQq0Sd2RIyoA/f6P3E2n9shE.jpg?size=161x160&quality=95&sign=1d6930b70d08c1969c4d4a7d0e61f1ef&type=album',
            'customer_company_name' => 'Название компании клиента',
            'customer_inn' => 'ИНН клиента',
            'customer_kpp' => 'КПП клиента',
            'invoice_product_name' => 'Название товара в счете',
            'invoice_product_count' => 'Количество товара в счете',
            'invoice_product_units' => 'Единица измерения',
            'invoice_product_price' => 'Цена за единицу',
            'invoice_product_price_total' => 'Цена всего',
        ];

        foreach ($macroslist as $key => $value) {
            $macos = new DocMacros();
            $macos->user_id = $this->userId;
            $macos->project_id = $this->projectId;
            $macos->name = $key;
            $macos->code = $key;
            $macos->default_value = $value;
            self::assertTrue($macos->save());
        }


        //--------

        $cases = [
            [
                'params' => [
                    'email' => Customer::find()->select('email')->where(['email' => 'test1@billing.ru'])->scalar(),
                    'doc_template_id' => $docTemplate->id,
                    'invoice_product_name' => 'Подписка на сервис',
                    'invoice_product_price' => 1990,
                    'invoice_product_count' => 1,
                    'customer_company_name' => 'Контора клиента',
                    'customer_inn' => '123123123123',
                    'customer_kpp' => '23423423412'
                ],
                'code' => 200
            ],
            [
                'params' => [
                    'email' => Customer::find()->select('email')->where(['email' => 'test1@billing.ru'])->scalar(),
                    'doc_template_id' => $docTemplate->id,
                    'invoice_product_name' => 'Подписка на сервис',
                    'invoice_product_price' => 0,
                    'invoice_product_count' => 1,
                    'customer_company_name' => 'Контора клиента',
                    'customer_inn' => '123123123123',
                    'customer_kpp' => '23423423412'
                ],
                'code' => 400
            ],
            [
                'params' => [
                    'email' => Customer::find()->select('email')->where(['email' => 'test1@billing.ru'])->scalar(),
                    'doc_template_id' => 11111,
                    'invoice_product_name' => 'Подписка на сервис',
                    'invoice_product_price' => 1990,
                    'invoice_product_count' => 1,
                    'customer_company_name' => 'Контора клиента',
                    'customer_inn' => '123123123123',
                    'customer_kpp' => '23423423412'
                ],
                'code' => 400
            ],
            [
                'params' => [
                    'email' => Customer::find()->select('email')->where(['email' => 'test1@billing.ru'])->scalar(),
                    'doc_template_id' => $docTemplate->id,
                    'invoice_product_name' => 'Подписка на сервис',
                    'invoice_product_price' => 1990,
                    'invoice_product_count' => 0,
                    'customer_company_name' => 'Контора клиента',
                    'customer_inn' => '123123123123',
                    'customer_kpp' => '23423423412'
                ],
                'code' => 400
            ],
//            [
//                'params' => [
//                    'email' => Customer::find()->select('email')->where(['email' => 'test1@billing.ru'])->scalar(),
//                    'payment_method_id' => $cardPaymentMethod->id,
//                    'amount' => 1000,
//                    'purpose' => 'test',
//                    'save_payment_method' => 1
//                ],
//                'code' => 200
//            ],
//            [
//                'params' => [
//                    'email' => Customer::find()->select('email')->where(['email' => 'test1@billing.ru'])->scalar(),
//                    'payment_method_id' => 10000,
//                    'amount' => 1000,
//                    'purpose' => 'test',
//                    'save_payment_method' => 0
//
//                ],
//                'code' => 400
//            ],
//            [
//                'params' => [
//                    'email' => 'test@bla.com',
//                    'payment_method_id' => 1,
//                    'amount' => 1000,
//                    'purpose' => 'test',
//                    'save_payment_method' => 0
//
//                ],
//                'code' => 400
//            ],
        ];

        foreach ($cases as $case) {
            $params = $case['params'];
            $I->sendPost('/invoice-payment-method/get-invoice-url', $params);
            $I->seeResponseCodeIs($case['code']);
            $I->seeResponseIsJson();

            if ($case['code'] === 200) {
                $res = JsonHelper::decode($I->grabResponse());
                $docUrl = ArrayHelper::getValue($res, 'data.doc_url');
                $I->sendGet($docUrl);
                $I->seeResponseCodeIs(200);
                $I->dontSeeResponseContains('href');
            }
        }

        self::assertEquals(1, InvoiceLog::find()->where(['project_id' => $this->projectId])->count());

    }
    public function testDoc()
    {
        $I = $this->tester;

        Customer::deleteAll(['project_id' => $this->projectId]);
        InvoiceLog::deleteAll(['project_id' => $this->projectId]);
        DocMacros::deleteAll(['project_id' => $this->projectId]);
        DocTemplate::deleteAll(['project_id' => $this->projectId]);
        Doc::deleteAll(['project_id' => $this->projectId]);

        self::assertEquals(0, Customer::find()->where(['project_id' => $this->projectId])->count());
        self::assertEquals(0, InvoiceLog::find()->where(['project_id' => $this->projectId])->count());
        self::assertEquals(0, CardPaymentMethod::find()->where(['project_id' => $this->projectId])->count());

        $cases = [
            [
                'params' => [
                    'email' => 'test1@billing.ru',
                    'phone' => '7999000001',
                ],
                'code' => 200
            ],
        ];

        foreach ($cases as $case) {
            $params = $case['params'];

            $I->sendPost('/customer', $params);
            $I->seeResponseCodeIs($case['code']);
            $I->seeResponseIsJson();


            if ($case['code'] === 200) {
                $id = $I->grabDataFromResponseByJsonPath('data.id')[0];
                $customer = Customer::findOne(['id' => $id, 'project_id' => $this->projectId]);
                self::assertEquals($id, $customer->id);
                self::assertTrue($customer->day_created_at > 100000);
//            self::assertTrue($customer->week_created_at > 0);
                self::assertTrue($customer->month_created_at > 100000);
                self::assertTrue($customer->year_created_at > 100000);
            }

        }

        $products = [
            [
                'name' => 'product_base',
                'purchase_type' => Product::PURCHASE_TYPE_SUBSCRIPTION,
                'is_auto_create_instance' => 1,
                'free_period' => 7
            ],
            [
                'name' => 'product_phone',
                'purchase_type' => Product::PURCHASE_TYPE_SUBSCRIPTION,
                'is_auto_create_instance' => 0,
                'free_period' => 14
            ]
        ];

        $rates = [
            [
                'name' => 't_1000',
                'cost' => 1000
            ],
            [
                'name' => 't_2000',
                'cost' => 2000
            ]
        ];

        foreach ($products as $product) {
            $model = new Product();
            $model->user_id = $this->userId;
            $model->project_id = $this->projectId;
            $model->is_auto_create_instance = $product['is_auto_create_instance'];
            $model->name = $product['name'];
            $model->code = HashHelper::getUuid4Hash();
            $model->is_active = 1;
            $model->purchase_type = $product['purchase_type'];
            $model->free_period = $product['free_period'];
            self::assertTrue($model->save());

            foreach ($rates as $key => $rate) {
                $modelRate = new Rate();
                $modelRate->user_id = $this->userId;
                $modelRate->project_id = $this->projectId;
                $modelRate->is_active = 1;
                $modelRate->is_hidden = 0;
                $modelRate->payment_period = 31;
                $modelRate->is_default = $key === 0 ? 1 : 0;
                $modelRate->code = HashHelper::getUuid4Hash();
                $modelRate->name = $product['name'] . '_' . $rate['name'];
                $modelRate->cost = $rate['cost'];
                $modelRate->product_id = $model->id;
                $modelRate->save();
                self::assertTrue($modelRate->save());
            }
        }

        $docTemplate = new DocTemplate();
        $docTemplate->user_id = $this->userId;
        $docTemplate->project_id = $this->projectId;
        $docTemplate->filename_template = 'filename_template';
        $docTemplate->name = 'Счет';
        $docTemplate->content = $this->getContent();
        $docTemplate->type_id = 1;
        $docTemplate->page_size = 'A4';
        $docTemplate->save();

        self::assertTrue($docTemplate->save());

        $macroslist = [
            'accounting_email' => 'Email бухгалтерии',
            'accounting_phone' => 'Телефон бухгалтерии',
            'contractor_company_name' => 'Название компании исполнителя',
            'contractor_bank_name' => 'Название банка исполнителя',
            'contractor_bank_bik' => 'БИК банка исполнителя',
            'contractor_bank_ks' => 'К/С банка исполнителя',
            'contractor_bank_rs' => 'Р/С банка исполнителя',
            'contractor_inn' => 'ИНН исполнителя',
            'contractor_kpp' => 'КПП исполнителя',
            'contractor_full_name' => 'ФИО ответственного лица',
            'contractor_position' => 'Должность ответственного лица (директор)',
            'contractor_image_signature' => 'https://sun9-66.userapi.com/impg/MxYdzZoGF6-rDGwV_V5XX4BO_DhofnrbI2crAw/WpgKtu1EzfU.jpg?size=72x37&quality=95&sign=ae7dbd894007b1d4da306db57da5dddc&type=album',
            'contractor_image_stamp' => 'https://sun9-12.userapi.com/impg/_Q4_lWmc8VaQ9p_blqpwEMHpz3tQq0Sd2RIyoA/f6P3E2n9shE.jpg?size=161x160&quality=95&sign=1d6930b70d08c1969c4d4a7d0e61f1ef&type=album',
            'customer_company_name' => 'Название компании клиента',
            'customer_inn' => 'ИНН клиента',
            'customer_kpp' => 'КПП клиента',
            'invoice_product_name' => 'Название товара в счете',
            'invoice_product_count' => 'Количество товара в счете',
            'invoice_product_units' => 'Единица измерения',
            'invoice_product_price' => 'Цена за единицу',
            'invoice_product_price_total' => 'Цена всего',
        ];

        foreach ($macroslist as $key => $value) {
            $macos = new DocMacros();
            $macos->user_id = $this->userId;
            $macos->project_id = $this->projectId;
            $macos->name = $key;
            $macos->code = $key;
            $macos->default_value = $value;
            self::assertTrue($macos->save());
        }


        //--------

        $cases = [
            [
                'params' => [
                    'email' => Customer::find()->select('email')->where(['email' => 'test1@billing.ru'])->scalar(),
                    'doc_template_id' => $docTemplate->id,
                    'invoice_product_name' => 'Подписка на сервис',
                    'invoice_product_price' => 1990,
                    'invoice_product_count' => 1,
                    'customer_company_name' => 'Контора клиента',
                    'customer_inn' => '123123123123',
                    'customer_kpp' => '23423423412'
                ],
                'code' => 200
            ],
            [
                'params' => [
                    'email' => 'bla',
                    'doc_template_id' => $docTemplate->id,
                ],
                'code' => 400
            ],

//            [
//                'params' => [
//                    'email' => Customer::find()->select('email')->where(['email' => 'test1@billing.ru'])->scalar(),
//                    'payment_method_id' => $cardPaymentMethod->id,
//                    'amount' => 1000,
//                    'purpose' => 'test',
//                    'save_payment_method' => 1
//                ],
//                'code' => 200
//            ],
//            [
//                'params' => [
//                    'email' => Customer::find()->select('email')->where(['email' => 'test1@billing.ru'])->scalar(),
//                    'payment_method_id' => 10000,
//                    'amount' => 1000,
//                    'purpose' => 'test',
//                    'save_payment_method' => 0
//
//                ],
//                'code' => 400
//            ],
//            [
//                'params' => [
//                    'email' => 'test@bla.com',
//                    'payment_method_id' => 1,
//                    'amount' => 1000,
//                    'purpose' => 'test',
//                    'save_payment_method' => 0
//
//                ],
//                'code' => 400
//            ],
        ];

        foreach ($cases as $case) {
            $params = $case['params'];
            $I->sendPost('/invoice-payment-method/get-doc-url', $params);
            $I->seeResponseCodeIs($case['code']);
            $I->seeResponseIsJson();

            if ($case['code'] === 200) {
                $res = JsonHelper::decode($I->grabResponse());
                $docUrl = ArrayHelper::getValue($res, 'data.doc_url');
                $I->sendGet($docUrl);
                $I->seeResponseCodeIs(200);
                $I->dontSeeResponseContains('href');
            }
        }
    }

    protected function getContent()
    {
        return '<style>
    body {
        font-size: 12px;
    }

    table {
        width: 100%;
    }

    table td {
        padding: 5px;
    }

    table, table td {
        border: 1px solid black;
        border-collapse: collapse;
    }

    .no-border {
        border: none;
    }

    .no-border-td td {
        border: none;
    }

    .no-border-bottom {
        border-bottom: none;
    }

    .border-bottom {
        border-bottom: 1px solid black;
    }

    .no-wrap {
        white-space: nowrap;
    }
</style>


<div style="color: #0073b7">
    <h3>Важно:</h3>

    <p>
        Прием платежей обрабатывается автоматически, поэтому чтобы платеж проходил быстро и не терялся, придерживайтесь
        следуюших рекомендаций:
    </p>

    <ol>
        <li>
            В качестве названия платежа укажите: <strong> "Оплата по счету №{{invoice_id}} от {{invoice_date}}"</strong>.
            Важен номер счета.
        </li>
        <li>
            Не объединяйте несколько счетов в один. 1 аккаунт - 1 счет - 1 оплата, 2 аккаунта - 2 счета - 2 оплаты.
        </li>
        <li>
            Закрывающие документы за прошлый месяц формируются автоматически до 15 числа текущего месяца. Доступны в
            разделе <strong>Баланс/Закрывающие документы</strong>.
        </li>
        <li>
            По вопросам, связанным с бухгалтерией, пишите на
            <strong> {{accounting_email}}</strong>.
        </li>
    </ol>
</div>


<hr>

{{contractor_company_name}}
<br/>
<br/>
Москва
<br/>
<br/>

<hr>

<table class="no-border">
    <tr>
        <td colspan="4" rowspan="2" class="no-border-bottom">
            {{contractor_bank_name}}
            <p>
                <small>Банк получателя</small>
            </p>
        </td>
        <td>БИК</td>
        <td>{{contractor_bank_bik}}</td>
    </tr>
    <tr>
        <td>Сч. №</td>
        <td class="no-wrap">{{contractor_bank_ks}}</td>
    </tr>
    <tr>
        <td>ИНН</td>
        <td>{{contractor_inn}}</td>
        <td>КПП</td>
        <td>{{contractor_kpp}}</td>
        <td rowspan="2">Сч. №</td>
        <td class="no-wrap" rowspan="2">{{contractor_bank_rs}}</td>
    </tr>
    <tr>
        <td colspan="4">
            {{contractor_company_name}}<br/>
            <small>Получатель</small>
        </td>
    </tr>
</table>

<h2 style="text-align: center;">Счёт на оплату № {{invoice_id}} от {{invoice_date}}</h2>

Поставщик: {{contractor_company_name}}<br/>
Покупатель: {{customer_company_name}}, ИНН {{customer_inn}}, КПП {{customer_kpp}}<br/>
<br/>
<hr>

<table class="no-border">
    <tr>
        <td>№</td>
        <td>Товары (работы, услуги)</td>
        <td>Кол-во</td>
        <td>Ед.</td>
        <td>Цена</td>
        <td>Сумма</td>
    </tr>

    <tr>
        <td>1</td>
        <td>{{invoice_product_name}}</td>
        <td style="text-align: right">{{invoice_product_count}}</td>
        <td style="text-align: right">{{invoice_product_units}}</td>
        <td style="text-align: right">{{invoice_product_price}}</td>
        <td style="text-align: right">{{invoice_product_price_total}}</td>
    </tr>
    <?php } ?>
    <tr class="no-border">
        <td class="no-border" colspan="6">&nbsp;</td>
    </tr>
    <tr class="no-border no-border-td">
        <td colspan="3"></td>
        <td colspan="2"><b>Итого к оплате:</b></td>
        <td style="text-align: right"><b>{{invoice_product_price_total}}</b></td>
    </tr>
    <tr class="no-border no-border-td">
        <td colspan="3"></td>
        <td colspan="2">В том числе НДС:</td>
        <td style="text-align: right">Без НДС</td>
    </tr>
</table>


<br/><br/>

Всего к оплате: {{invoice_product_price_total_as_word}}
<hr style="height: 3px; color: black;"/>
<br/>
<hr>

<table class="no-border no-border-td">
    <tr>
        <td style="vertical-align: bottom">Поставщик</td>
        <td class="border-bottom" style="vertical-align: bottom">{{contractor_position}}</td>

        <td></td>
        <td><img src="{{contractor_image_signature}}" alt=""/></td>
        <td></td>
        <td style="vertical-align: bottom;">{{contractor_full_name}}</td>
    </tr>
    <tr>
        <td></td>
        <td style="border-top: 1px solid black;">
            <small>должность</small>
        </td>
        <td></td>
        <td style="border-top: 1px solid black;">
            <small>подпись</small>
        </td>
        <td></td>
        <td style="border-top: 1px solid black;">
            <small>расшифровка подписи</small>
        </td>
    </tr>
    <tr>
        <td colspan="6" style="text-align: right;">
            <strong>М.П.</strong> <img src="{{contractor_image_stamp}}" alt=""/>
        </td>
    </tr>
</table>';
    }
}