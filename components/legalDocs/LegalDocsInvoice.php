<?php

namespace app\components\legalDocs;

use app\models\PaymentQueue;
use app\models\User;
use Mpdf\MpdfException;
use Mpdf\Output\Destination;

/**
 * Class LegalDocsInvoice
 * @package app\components\legalDocs
 */
class LegalDocsInvoice extends LegalDocsCommon
{
    public const TYPE_SERVICE = 1;
    public const TYPE_INTEGRATION = 2;
    /**
     * Goods
     * @var array
     */
    private $goods = [];

    /**
     * Add goods to invoice
     * @param string $name
     * @param int $amount
     * @param int $price
     * @param string $units
     * @return self
     */
    public function addGoods($name, $amount, $price, $units = "")
    {
        $this->goods[] = [
            'name' => $name,
            'amount' => $amount,
            'price' => sprintf('%.2f', $price),
            'total' => sprintf('%.2f', $amount * $price),
            'units' => $units
        ];

        return $this;
    }

    /**
     * Render invoice
     * @throws MpdfException
     */
    public function render()
    {
        $customerId = User::findOne($this->customer->user_id)->customer_id;
        $html = $this->view->render('invoice', [
            'contractor' => $this->contractor,
            'customer' => $this->customer,
            'number' => $this->number,
            'date' => $this->date,
            'goods' => $this->goods
        ], $this);

        $name = 'osintmonster_invoice_' . $customerId . '.pdf';

        $this->setTitle($name);
        $pdf = $this->pdf;
        $pdf->SetTitle($name);

        $pdf->WriteHTML($html);

        return $pdf->Output($name, Destination::STRING_RETURN);
    }

    public static function generateNumber($userId)
    {
        $user = User::findOne($userId);
        $count = (int)PaymentQueue::find()
            ->where([
                'user_id' => $userId,
                'comment' => 'Manual payment',
                'action_id' => PaymentQueue::ACTION_ID_PAYMENT
            ])
            ->count();
        $number = $count + 1;
        return $user->customer_id . '_' . $number;
    }
}