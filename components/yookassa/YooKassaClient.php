<?php
/**
 * Created by PhpStorm.
 * User: aleksey
 * Date: 02.04.2021
 * Time: 18:23
 */

namespace app\components\yookassa;

use app\models\User;
use YooKassa\Client;

class YooKassaClient
{


    public static function getShopId()
    {
        return \Yii::$app->params['credentials']['yookassa']['shopId'];
    }

    public static function getShopKey()
    {
        return \Yii::$app->params['credentials']['yookassa']['shopKey'];
    }

    public static function getPaymentUrl($customerNumber, $tid, $sum, $savePaymentMethod = false)
    {
        $user = User::find()->where(['customer_id' => $customerNumber])->one();

        $client = new Client();
        $client->setAuth(self::SHOP_ID, self::SHOP_KEY);

        $params = [
            'amount' => [
                'value' => $sum,
                'currency' => 'RUB',
            ],
            'receipt' => [
                'customer' => [
                    'email' => $user->email
                ],
                'items' => [
                    [
                        'description' => 'Пополнение баланса ApiMonster',
                        'amount' => [
                            'value' => $sum,
                            'currency' => 'RUB'
                        ],
                        'vat_code' => 1,
                        'quantity' => 1
                    ]
                ]
            ],
            'confirmation' => [
                'type' => 'redirect',
                'return_url' => 'https://apimonster.ru/',
            ],
            'capture' => true,
            'description' => $customerNumber,
        ];

        if ($savePaymentMethod) {
            $params['save_payment_method'] = true;
            $params['payment_method_data'] = [
                'type' => 'bank_card'
            ];
        }


        $payment = $client->createPayment(
            $params,
            uniqid('', true)
        );
        $url = $payment->getConfirmation()->getConfirmationUrl();
        return $url;
    }

    /**
     * @param $customerId
     * @param $paymentMethodId
     * @param $amount
     * @return \YooKassa\Request\Payments\CreatePaymentResponse|null
     * @throws \YooKassa\Common\Exceptions\ApiException
     * @throws \YooKassa\Common\Exceptions\BadApiRequestException
     * @throws \YooKassa\Common\Exceptions\ExtensionNotFoundException
     * @throws \YooKassa\Common\Exceptions\ForbiddenException
     * @throws \YooKassa\Common\Exceptions\InternalServerError
     * @throws \YooKassa\Common\Exceptions\NotFoundException
     * @throws \YooKassa\Common\Exceptions\ResponseProcessingException
     * @throws \YooKassa\Common\Exceptions\TooManyRequestsException
     * @throws \YooKassa\Common\Exceptions\UnauthorizedException
     */
    public static function sendAutopay($customerId, $paymentMethodId, $amount)
    {
        $client = new Client();
        $client->setAuth(self::SHOP_ID, self::SHOP_KEY);

        $params = [
            'amount' => [
                'value' => $amount,
                'currency' => 'RUB',
            ],
            'capture' => true,
            'description' => $customerId,
            'payment_method_id' => $paymentMethodId
        ];

        $payment = $client->createPayment(
            $params,
            uniqid('', true)
        );

        return $payment;
    }

}