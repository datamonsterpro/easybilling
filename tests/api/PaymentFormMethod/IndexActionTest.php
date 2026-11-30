<?php

namespace api\PaymentFormMethod;

use app\components\common\AppCodeceptionUnit;
use app\models\CardPaymentMethod;
use app\models\DocTemplate;
use app\models\PaymentFormMethod;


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

    public function testCommon()
    {
        $I = $this->tester;

        PaymentFormMethod::deleteAll(['user_id' => $this->userId]);
        CardPaymentMethod::deleteAll(['user_id' => $this->userId]);

        $cardPaymentMethod = new CardPaymentMethod();
        $cardPaymentMethod->user_id = $this->userId;
        $cardPaymentMethod->project_id = $this->projectId;
        $cardPaymentMethod->is_active = 1;
        $cardPaymentMethod->name = 'Yoomoney';
        $cardPaymentMethod->service_id = CardPaymentMethod::SERVICE_YOOKASSA;
        $cardPaymentMethod->currency = 'RUB';
        $cardPaymentMethod->shop_id = '827796';
        $cardPaymentMethod->token = 'live_n3xgOCEiB7T5g1FTvjd0tSRtCedT0PQDpbP1vyhVThI';
        $cardPaymentMethod->redirect_url = 'https://apimonster.ru/';
        self::assertTrue($cardPaymentMethod->save());

        $docTemplate = new DocTemplate();
        $docTemplate->user_id = $this->userId;
        $docTemplate->project_id = $this->projectId;
        $docTemplate->filename_template = 'filename_template';
        $docTemplate->name = 'Счет';
        $docTemplate->type_id = 1;
        $docTemplate->content = 'bla';
        $docTemplate->page_size = 'A4';
        self::assertTrue($docTemplate->save());

        $model = new PaymentFormMethod();
        $model->user_id = $this->userId;
        $model->project_id = $this->projectId;
        $model->type_id = PaymentFormMethod::TYPE_ID_CARD;
        $model->is_active = 1;
        $model->payment_amount_min = 100;
        $model->name = 'Yoomoney';
        $model->card_payment_method_id = $cardPaymentMethod->id;
        $model->invoice_template_id = $docTemplate->id;
        $model->order_id = 1;
        self::assertTrue($model->save());

        $I->sendGet('/payment-form-method', []);
        $I->seeResponseCodeIs(200);
        $I->seeResponseIsJson();
        $I->seeResponseContains('card_payment_method_id');
    }
}