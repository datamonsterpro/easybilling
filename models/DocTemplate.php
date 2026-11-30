<?php

namespace app\models;


use app\components\common\AppModel;

/**
 * This is the model class for table "doc_template".
 *
 * @property int $id
 * @property int $user_id
 * @property int $project_id
 * @property string $name
 * @property string $filename_template
 * @property int $type_id
 * @property string $page_size
 * @property string $content
 * @property int $created_at
 */
class DocTemplate extends AppModel
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'doc_template';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'project_id', 'name', 'filename_template', 'type_id', 'page_size', 'content', 'created_at'], 'required'],
            [['user_id', 'project_id', 'type_id', 'created_at'], 'integer'],
            [['content'], 'string'],
            [['name', 'filename_template'], 'string', 'max' => 255],
            [['page_size'], 'string', 'max' => 10],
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
            'name' => 'Название',
            'filename_template' => 'Шаблон названия скачиваемого документ',
            'type_id' => 'Тип документа',
            'page_size' => 'Формат страницы',
            'content' => 'Содержимое',
            'created_at' => 'Создан',
        ];
    }

    public static function getTypeList()
    {
        return [
            1 => 'Счет',
            2 => 'Договор на подписку на сервис',
            3 => 'Договор на интеграцию',
            4 => 'Приложение к договору',
            5 => 'Акт',
            100 => 'Другое',
        ];
    }

}
