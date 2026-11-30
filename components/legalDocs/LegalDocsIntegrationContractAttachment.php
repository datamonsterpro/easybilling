<?php

namespace app\components\legalDocs;

use app\models\User;
use Mpdf\MpdfException;
use Mpdf\Output\Destination;

/**
 * Class LegalDocsContract
 * @package app\components\legalDocs
 */
class LegalDocsIntegrationContractAttachment extends LegalDocsCommon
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

        $amount = 50000;

        $contract = new LegalDocsIntegrationContract();
        $contract->setCustomer($this->customer->id);
        $contractId = $contract->getDocId();
        $contractDate = $contract->getDate();

        $html = $this->view->render('integrationContractAttachment', [
            'contractor' => $this->contractor,
            'customer' => $this->customer,
            'customerId' => $customerId,
            'number' => $this->number,
            'amount' => $amount,
            'date' => $this->date,
            'withSign' => $this->withSign,
            'signatureImage' => $this->signatureImage,
            'stampImage' => $this->stampImage,
            'docId' => $this->getDocId(),
            'contractId' => $contractId,
            'contractDate' => $contractDate,
            'site' => $this->site
        ], $this);

        $name = 'osintmonster_integration_contract_attachment_' . $customerId . '.pdf';
        $this->setTitle($name);
        $pdf = $this->pdf;
        $pdf->SetTitle($name);
        $pdf->WriteHTML($html);
        return $pdf->Output($name, Destination::STRING_RETURN);
    }
}