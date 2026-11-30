<?php

namespace app\models;

use app\components\ArrayHelper;
use app\components\common\AppModel;
use app\components\helpers\DateHelper;
use app\components\helpers\TextHelper;

/**
 * This is the model class for table "closing_doc".
 *
 * @property int $id
 * @property int $user_id
 * @property int $project_id
 * @property int $customer_id
 * @property int $type_id
 * @property string $url
 * @property string $url_hash
 * @property int $date_at
 * @property int $created_at
 */
class ClosingDoc extends AppModel
{

    const TYPE_ID_CERTIFICATE_OF_COMPLETION_OF_WORK = 1;
    const TYPE_ID_CHECK = 2;


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'closing_doc';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'project_id', 'customer_id', 'type_id', 'url', 'date_at', 'created_at'], 'required'],
            [['user_id', 'project_id', 'customer_id', 'type_id', 'date_at', 'created_at'], 'integer'],
            [['url'], 'string'],
            [['url_hash'], 'string', 'max' => 32],
            [['url'], 'url'],
            [['type_id'], 'in', 'range' => [self::TYPE_ID_CERTIFICATE_OF_COMPLETION_OF_WORK, self::TYPE_ID_CHECK]],
            [['customer_id', 'url_hash', 'date_at'], 'unique', 'targetAttribute' => ['customer_id', 'url_hash', 'date_at']],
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
            'customer_id' => 'Клиент',
            'type_id' => 'Тип документа',
            'url' => 'Url',
            'date_at' => 'Период',
            'created_at' => 'Создано',
        ];
    }

    public function beforeValidate()
    {
        if (!$this->url_hash && $this->url) {
            $this->url_hash = md5($this->url);
        }
        return parent::beforeValidate();
    }

    public static function saveBatch($projectId, $monthAt, $batch, $typeId)
    {
        $rows = ArrayHelper::safeExplode($batch, "\n");

        $items = [];

        foreach ($rows as $row) {
            $rowData = ArrayHelper::safeExplode($row, ';');
            $item = [
                'customer_id' => null,
                'type_id' => null,
                'url' => null,
                'date_at' => null,
            ];
            foreach ($rowData as $key => $value) {

                if (is_numeric($value)) {
                    $value = (int)$value;
                    $customer = Customer::find()
                        ->where(
                            [
                                'project_id' => $projectId,
                                'external_id' => $value,
                            ]
                        )
                        ->one();
                    if ($customer) {
                        $item['customer_id'] = $customer->id;
                    } else {
                        $customer = Customer::find()
                            ->where(
                                [
                                    'id' => $value,
                                    'project_id' => $projectId
                                ]
                            )
                            ->one();
                        if ($customer) {
                            $item['customer_id'] = $customer->id;
                        }
                    }
                }

                if (TextHelper::hasText($value, 'https')) {
                    $item['url'] = $value;
                }
                $item['type_id'] = $typeId;
                $item['date_at'] = DateHelper::formatAsFrom($monthAt . '-01');
            }
            if ($item['customer_id']) {
                $items[] = $item;
            }
        }

        if ($items) {
            $project = Project::findOne($projectId);
            foreach ($items as $item) {
                $model = new ClosingDoc();
                $model->user_id = $project->user_id;
                $model->project_id = $projectId;
                $model->customer_id = $item['customer_id'];
                $model->type_id = $item['type_id'];
                $model->url = $item['url'];
                $model->date_at = $item['date_at'];
                if (!$model->save()) {
//                    var_dump($model->getErrors());
//                    die;
                }
            }
        }

    }

    public static function getTypeList()
    {
        return [
            self::TYPE_ID_CERTIFICATE_OF_COMPLETION_OF_WORK => 'Акт',
            self::TYPE_ID_CHECK => 'Чек',
        ];
    }

}
