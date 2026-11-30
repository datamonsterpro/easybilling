<?php

namespace app\components\legalDocs;

use app\models\User;
use Mpdf\MpdfException;
use Mpdf\Output\Destination;

/**
 * Class LegalDocsContract
 * @package app\components\legalDocs
 */
class LegalDocsIntegrationContractAct extends LegalDocsCommon
{
    /**
     * With sign
     * @var bool
     */
    protected $withSign = 1;

    /**
     * Set with sign
     * @param bool $withSign
     * @return self
     */
    public function setWithSign($withSign)
    {
        $this->withSign = $withSign;
        return $this;
    }

    /**
     * Render contract
     * @return string
     * @throws MpdfException
     */
    public function render()
    {
        $customerId = null;
        if ($this->customer) {
            $customerId = User::findOne($this->customer->user_id)->customer_id;
        }
        $amount = \Yii::$app->request->get('amount');

        $this->setAmount($amount);

        $contract = new LegalDocsIntegrationContract();
        $contract->setCustomer($this->customer->id);
        $contractId = $contract->getDocId();
        $contractDate = $contract->getDate();

        $html = $this->view->render('integrationContractAct', [
            'contractor' => $this->contractor,
            'customer' => $this->customer,
            'customerId' => $customerId,
            'number' => $this->number,
            'amount' => $this->amount,
            'withSign' => $this->withSign,
            'signatureImage' => $this->signatureImage,
            'stampImage' => $this->stampImage,
            'contractId' => $contractId,
            'contractDate' => $contractDate,
            'site' => $this->site,
            'date' => $this->getDate()
        ], $this);

        $name = 'osintmonster_integration_contract_act_' . $customerId . '.pdf';
        $this->setTitle($name);
        $pdf = $this->pdf;
        $pdf->SetTitle($name);
        $pdf->WriteHTML($html);
        return $pdf->Output($name, Destination::STRING_RETURN);
    }
}