<?php

namespace app\components\legalDocs;

use app\components\helpers\AppHelper;
use app\components\helpers\DateHelper;
use app\models\Details;
use app\models\PaymentQueue;
use app\models\User;
use Exception;
use Mpdf\Mpdf;
use Yii;
use yii\base\ViewContextInterface;
use yii\web\View;

/**
 * Class LegalDocsCommon
 * @package app\components\legalDocs
 */
abstract class LegalDocsCommon implements ViewContextInterface
{
    const CONTRACTOR_USER_ID = 6;

    /**
     * @var Mpdf
     */
    protected $pdf;

    /**
     * @var View
     */
    protected $view;

    /**
     * @var Details
     */
    protected $contractor;

    /**
     * @var Details
     */
    protected $customer;

    /**
     * Document number
     * @var int
     */
    protected $number = 0;

    /**
     * Document date
     * @var string
     */
    protected $date = "";

    /**
     * Document title
     * @var string
     */
    protected $title = "";

    protected $amount;


    protected $signatureImage;
    protected $stampImage;
    protected $site;


    public function __construct()
    {
        $tmpDir = Yii::getAlias('@runtime') . '/pdf';
        $this->pdf = new Mpdf(['tempDir' => $tmpDir]);
        $this->view = new View();
        $this->contractor = Details::findOne(['user_id' => self::CONTRACTOR_USER_ID]);

        $this->signatureImage = Yii::$app->params['images']['signature_small'];
        $this->stampImage = Yii::$app->params['images']['stamp'];
        $this->site = AppHelper::getFrontHost();
    }

    /**
     * Set document date
     * @param int $timestamp
     * @return self
     */
    public function setDate($timestamp)
    {
        $date = date('d', $timestamp) . ' ' . DateHelper::getMonthByIndex2(date('n', $timestamp)) . ' ' . date('Y', $timestamp);
        $this->date = $date;
        return $this;
    }


    public function getDate()
    {
        if (!$this->date) {
            $this->setDate($this->customer->created_at);
        }
        return $this->date;
    }


    /**
     * Set document number
     * @param int $number
     * @return self
     */
    public function setNumber($number)
    {
        $this->number = $number;
        return $this;
    }

    /**
     * Get views path
     * @return string
     */
    public function getViewPath()
    {
        return dirname(__FILE__) . '/views';
    }

    /**
     * Set customer
     * @param int $id
     * @return self
     * @throws Exception
     */
    public function setCustomer($id)
    {
        $this->customer = Details::findOne($id);
        return $this;
    }

    public function setDetail($id)
    {
        $this->customer = Details::findOne($id);
        return $this;
    }


    /**
     * Get document title
     * @return string
     */
    public function getTitle()
    {
        return $this->title;
    }

    /**
     * Set document title
     * @param $title
     */
    public function setTitle($title)
    {
        $this->title = $title;
    }

    public function getDocId()
    {
        $userId = $this->customer->user_id;
        $customerId = User::findOne($userId)->customer_id;
        $paymentsCount = PaymentQueue::find()
                ->where(
                    [
                        'customer_id' => $customerId,
                        'action_id' => PaymentQueue::ACTION_ID_PAYMENT
                    ]
                )
                ->count() + 1;
        return (int)$customerId . '_' . (int)$paymentsCount;
    }

    public function setAmount($value)
    {
        $this->amount = $value;
    }

    protected function checkAmount($amount, $min = 1000, $max = 10000000)
    {
        $result = (int)$amount;
        $result = min($result, $max);
        $result = max($result, $min);
        return $result;
    }
}