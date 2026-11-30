<?php
/**
 * Created by PhpStorm.
 * User: aleksey
 * Date: 02.04.2021
 * Time: 18:45
 */

namespace app\components\yookassa;


use app\components\helpers\ArrayHelper;
use app\components\helpers\JsonHelper;

class YooKassaParser
{

    private $data;

    public function load($raw)
    {
        $this->data = JsonHelper::decode($raw);
    }

    public function getData()
    {
        return $this->data;
    }

    public function getStatus()
    {
        $result = ArrayHelper::getValue($this->data, 'object.status');
        return $result;
    }

    public function getEvent()
    {
        $result = ArrayHelper::getValue($this->data, 'event');
        return $result;
    }

    public function getPaidAmount()
    {
        $result = ArrayHelper::getValue($this->data, 'object.amount.value');
        return $result;
    }

    public function getCustomerId()
    {
        $result = ArrayHelper::getValue($this->data, 'object.description');
        return (int)$result;
    }

    public function getId()
    {
        $result = ArrayHelper::getValue($this->data, 'object.id');
        return $result;
    }

    public function getTitle()
    {
        $result = ArrayHelper::getValue($this->data, 'object.payment_method.title');
        return $result;
    }

    public function isAutopay()
    {
        $result = ArrayHelper::getValue($this->data, 'object.payment_method.saved') == true;
        return $result;
    }

    public function getPaymentMethodId()
    {
        $result = ArrayHelper::getValue($this->data, 'object.payment_method.id');
        return $result;
    }

    public function getCardFirst6()
    {
        $result = ArrayHelper::getValue($this->data, 'object.payment_method.card.first6');
        return $result;
    }

    public function getCardLast4()
    {
        $result = ArrayHelper::getValue($this->data, 'object.payment_method.card.last4');
        return $result;
    }
}