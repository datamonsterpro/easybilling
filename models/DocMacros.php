<?php

namespace app\models;

use app\components\common\AppModel;
use app\components\helpers\CurrencyHelper;

/**
 * This is the model class for table "doc_macros".
 *
 * @property int $id
 * @property int $user_id
 * @property int $project_id
 * @property string $name
 * @property string $code
 * @property string|null $default_value
 * @property int $created_at
 */
class DocMacros extends AppModel
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'doc_macros';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['default_value'], 'default', 'value' => null],
            [['user_id', 'project_id', 'name', 'code', 'created_at'], 'required'],
            [['user_id', 'project_id', 'created_at'], 'integer'],
            [['name', 'code'], 'string', 'max' => 50],
            [['default_value'], 'string', 'max' => 255],
            [['project_id', 'code'], 'unique', 'targetAttribute' => ['project_id', 'code']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'project_id' => 'Project ID',
            'name' => 'Name',
            'code' => 'Code',
            'default_value' => 'Default Value',
            'created_at' => 'Created At',
        ];
    }


    /**
     * @param $customer Customer
     * @param $invoice InvoiceLog
     * @param $requestData
     * @return array
     */
    public static function buildParams($customer, $invoice, $requestData = [])
    {
        $result = [
            'invoice_id' => $invoice ? $invoice->id : null,
            'customer_id' => $customer->id,
            'contract_id' => $customer->contract_id,
            'contract_date' => date('d.m.Y H:i', $customer->created_at),
            'invoice_date' => date('Y-m-d'),
        ];

        $docMacroses = DocMacros::find()
            ->where(['project_id' => $customer->project_id])
            ->all();

        /**
         * @var $docMacroses DocMacros[]
         */
        foreach ($docMacroses as $docMacros) {
            if (isset($requestData[$docMacros->code])) {
                $result[$docMacros->code] = $requestData[$docMacros->code];
            } else {
                $result[$docMacros->code] = $docMacros->default_value;
            }
        }

        if (isset($result['invoice_product_price']) && isset($result['invoice_product_count'])) {
            $result['invoice_product_price_total'] = $result['invoice_product_price'] * $result['invoice_product_count'];
            $result['invoice_product_price_total'] = (float)$result['invoice_product_price_total'];
        }

        if (isset($result['invoice_product_price_total'])) {
            $result['invoice_product_price_total_as_word'] = CurrencyHelper::moneyToWords($result['invoice_product_price_total']);
        }

        return $result;
    }

    public static function getSystemList()
    {
        $items = [
            'customer_id' => 'ID клиента',
            'invoice_id' => 'ID счета',
            'contract_id' => 'ID договора',
            'contract_date' => 'Дата в договоре (дата создания клиента)',
            'invoice_date' => 'Дата в счете (текущая)',
            'invoice_product_price_total' => 'Цена всего',
            'invoice_product_price_total_as_word' => 'Цена всего (прописью)',
        ];
        return $items;
    }

    public static function getDefaultList()
    {
        $items = [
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
            'contractor_image_signature' => 'URL изображения с подписью',
            'contractor_image_stamp' => 'URL изображения с печатью',
            'customer_company_name' => 'Название компании клиента',
            'customer_inn' => 'ИНН клиента',
            'customer_kpp' => 'КПП клиента',
            'invoice_product_name' => 'Название товара в счете',
            'invoice_product_count' => 'Количество товара в счете',
            'invoice_product_units' => 'Единица измерения',
            'invoice_product_price' => 'Цена за единицу',
        ];
        return $items;
    }

}
