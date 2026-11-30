<?php

namespace app\components\widgets;

use app\components\common\AppPdf;
use app\components\helpers\JsonHelper;
use app\models\Doc;
use app\models\DocTemplate;
use Mpdf\Mpdf;
use Mpdf\Output\Destination;

class DocGeneratorWidget extends AppPdf
{

    /**
     * @var Doc
     */
    public $model;

    /**
     * Get views path
     * @return string
     */
    public function getViewPath()
    {
        return __DIR__ . '/views';
    }


    public function getAttachmentName()
    {
        $docTemplate = DocTemplate::findOne($this->model->doc_template_id);
        return $docTemplate->filename_template . '.pdf';
    }


    public function render()
    {
        $tmpDir = \Yii::getAlias('@runtime') . '/pdf';
        $pdf = new Mpdf([
            'tempDir' => $tmpDir,
            'format' => 'A4',
            'margin_left' => 6,
            'margin_right' => 6,
            'margin_top' => 6,
            'margin_bottom' => 0,
            'margin_header' => 0,
            'margin_footer' => 0,
            'orientation' => 'P'
        ]);


        $fontSize = 12;

        $docTemplate = DocTemplate::findOne($this->model->doc_template_id);

        $content = $docTemplate->content;

        $params = JsonHelper::decode($this->model->params);

        foreach ($params as $key => $value) {
            if (is_null($value)) {
                {
                    $value = '';
                }
            }
            $content = str_replace('{{' . $key . '}}', $value, $content);
        }

        $name = $docTemplate->name;

//        $content = nl2br($content);
        $content = str_replace('<br/>', '<br>', $content);

        $html = $this->view->render('docGeneratorWidget', [
            'content' => $content,
        ], $this);

        $pdf->WriteHTML($html);
        $pdf->SetTitle($this->getAttachmentName());

//        $pdf->AddPage();

        return $pdf->Output($name, Destination::STRING_RETURN);
    }

}