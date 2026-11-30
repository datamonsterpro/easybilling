<?php
/**
 * Created by PhpStorm.
 * User: alekseylaptev
 * Date: 23.05.17
 * Time: 20:12
 */

namespace app\components\common;

use app\components\helpers\AppHelper;
use app\components\helpers\DateHelper;
use app\components\helpers\JsonHelper;
use app\components\Logger;
use app\components\Translate;
use app\models\BalanceChangeLog;
use app\models\ChInsertQueue;
use app\models\Click;
use app\models\CommandExecuteLog;
use app\models\CustomerDiscount;
use app\models\DocMacros;
use app\models\DomainFile;
use app\models\EmailEventLog;
use app\models\EventQueue;
use app\models\InvoiceLog;
use app\models\ProductDiscount;
use app\models\ProductInstance;
use app\models\Rate;
use app\models\Stat;
use app\models\Subscription;
use app\models\TgstatPost;
use app\models\Transaction;
use app\models\UserQueryChExecuteLog;
use app\models\UserQueryError;
use app\models\YoutubeApiKey;
use app\models\YoutubeChannelList;
use app\models\YoutubeChannelStat;
use app\models\YoutubeVideoStat;
use Yii;
use yii\base\Exception;
use yii\base\InvalidConfigException;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;

class AppModel extends ActiveRecord
{
    public $date_range;
    public $from_date;
    public $to_date;

    /**
     * Флаг, что надо создать связку моделей для удобства юзера как базовая настройка
     * @var bool
     */
    protected $createChildModels = false;
    private static $cachedModels;
    protected $ignoreIsNewRecord = false;

    public const STATUS_ID_NEW = 1;
    public const STATUS_ID_IN_PROCESSING = 2;
    public const STATUS_ID_SUCCESS = 3;
    public const STATUS_ID_FAIL = 4;
    public const STATUS_ID_EVENT_NOT_FOUND = 5;
    public const STATUS_ID_IS_ABORTED_BY_CONDITION = 6;
    public const STATUS_ID_IS_SKIPPED = 7;

    /**
     * @return object|ActiveQuery
     * @throws InvalidConfigException
     */
    public static function find()
    {
        return Yii::createObject(AppQuery::class, [get_called_class()]);
    }

    public function beforeValidate()
    {
        if (($this->isNewRecord && !$this->isSearchModel()) || $this->ignoreIsNewRecord) {
            if ($this->hasAttribute('created_at')) {
                if (!$this->created_at) {
                    $this->created_at = time();
                }
                $createdAt = (int)$this->created_at;
            } else {
                $createdAt = time();
            }

            if ($createdAt < 1577826000) {
                throw new Exception('Invalid created_at: ' . $createdAt);
            }

            $defaultValues = [
                'created_at' => $createdAt,
                'month_created_at' => DateHelper::getFirstDayOfMonth($createdAt),
                'year_created_at' => DateHelper::getFirstDayOfYear($createdAt),
                'day_created_at' => DateHelper::formatAsFrom($createdAt)
            ];
            foreach ($defaultValues as $attr => $value) {
                if ($this->hasAttribute($attr) && !$this->$attr) {
                    $this->$attr = $value;
                }
            }
        }

        if (!$this->isSearchModel()) {
            if ($this->hasAttribute('updated_at')) {
                if (!$this->updated_at) {
                    $this->updated_at = time();
                }
                $updatedAt = $this->updated_at;
            } else {
                $updatedAt = time();
            }

            $defaultValues = [
                'updated_at' => $updatedAt,
            ];

            foreach ($defaultValues as $attr => $value) {
                if ($this->hasAttribute($attr) && !$this->$attr) {
                    $this->$attr = $value;
                }
            }
        }

        $this->prepareDates();

        return parent::beforeValidate();
    }

    /**
     * Задает атрибут и тутже сохраняет
     *
     * @param $attr
     * @param $value
     *
     * @return bool
     */
    public function setAttr($attr, $value)
    {
        return $this->updateAttributes([
            $attr => $value
        ]);
    }

    /**
     * Форматирует дату для корректного поиска по диапазону
     */
    protected function prepareDates()
    {
        if ($this->from_date) {
            $this->from_date = DateHelper::formatAsFrom($this->from_date);
        }

        if ($this->to_date) {
            $this->to_date = DateHelper::formatAsTo($this->to_date);
        }
    }

    /**
     * @return AppModel
     */
    public static function getEmptyModel()
    {
        $class = get_called_class();

        return new $class;
    }

    public static function getCachedModelById($id)
    {
        $index = get_called_class() . $id;
        if (!isset(self::$cachedModels[$index])) {
            $model = self::findOne($id);
            self::$cachedModels[$index] = $model;
        }

        return self::$cachedModels[$index];
    }

    /**
     * @throws \yii\db\Exception
     */
    public function truncate()
    {
        return Yii::$app->db->createCommand('TRUNCATE TABLE ' . self::tableName())->execute();
    }

    protected function isSearchModel()
    {
        $class = get_called_class();
        return strpos($class, 'Search') > 0;
    }

    /**
     * Проверяет, имеет ли юзер доступ к данной модели
     *
     * @param $userId
     *
     * @return bool
     */
    public function hasAccess($userId)
    {
        return true;
    }

    /**
     * Задает кранюю дату, на которую получены данные из апи в ch
     *
     * @param $timestamp
     * @param string $attr
     *
     * @throws Exception
     */
    public function updateLastParsedDayAt($timestamp, $attr = 'last_parsed_day_at')
    {
        if ($this->hasAttribute($attr)) {
            $this->setAttr($attr, DateHelper::getDayTimestamp($timestamp));
        } else {
            throw new Exception('Надо завести атрибут ' . $attr);
        }
    }

    public function getCopy()
    {
        $model = clone $this;

        $resetAttrs = ['id', 'created_at'];

        foreach ($resetAttrs as $attr) {
            if ($model->hasAttribute($attr)) {
                $model->{$attr} = null;
            }
        }

        $model->setIsNewRecord(true);

        return $model;
    }

    public function canDelete()
    {
        return true;
    }

    public function canUpdate()
    {
        return true;
    }

    protected function getAttrChanges()
    {
        $result = [];
        foreach ($this->attributes as $attr => $value) {
            if (!isset($this->oldAttributes[$attr]) || $this->oldAttributes[$attr] != $value)
                $result[$attr] = [
                    'old' => isset($this->oldAttributes[$attr]) ? $this->oldAttributes[$attr] : null,
                    'new' => $value
                ];
        }

        return $result;
    }

    public static function getAttrLabel($attr)
    {
        $class = get_called_class();
        $model = new $class;
        return ArrayHelper::getValue($model->attributeLabels(), $attr, $attr);
    }

    public function getAttributesValues()
    {
        $attrs = $this->attributes();
        $result = [];
        foreach ($attrs as $attr) {
            $result[$attr] = $this->$attr;
        }
        return $result;
    }

    /**
     * @param $attrs []
     */
    protected function castAttrsToString($attrs)
    {
        foreach ($attrs as $attr) {
            if ($this->hasAttribute($attr)) {
                $this->setAttr($attr, (string)$this->$attr);
            }
        }
    }

    public function save($runValidation = true, $attributeNames = null)
    {
        $result = parent::save($runValidation, $attributeNames);
        if (!$result) {
            switch (get_called_class()) {
                case ProductInstance::class:
                case Subscription::class:
                case Transaction::class:
                case BalanceChangeLog::class:
                case CustomerDiscount::class:
                case CommandExecuteLog::class:
                case InvoiceLog::class:
                case EmailEventLog::class:
                case Click::class:
                case EventQueue::class:
                    Yii::error($this->errors);
                    if (AppHelper::isCLI()) {
                        Logger::error(JsonHelper::encode($this->errors));
                    }
            }

            if (!AppHelper::isCLI()) {
                switch (get_called_class()) {
                    case ProductDiscount::class:
                    case DocMacros::class:
                    case Rate::class:
                        Yii::$app->session->addFlash('model_errors', $this->errors);
                }
            }
        }
        return $result;
    }

    /**
     * @return string[]
     * @throws InvalidConfigException
     */
    public static function getList()
    {
        return static::find()
            ->orderBy(['name' => SORT_ASC])
            ->select(['name', 'id'])
            ->indexBy('id')
            ->column();
    }

    public static function getStatusList()
    {
        $items = [
            self::STATUS_ID_NEW => 'Новый',
            self::STATUS_ID_IN_PROCESSING => 'В обработке',
            self::STATUS_ID_SUCCESS => 'Готов',
            self::STATUS_ID_FAIL => 'Ошибка',
            self::STATUS_ID_EVENT_NOT_FOUND => 'Обработчик события не найден',
            self::STATUS_ID_IS_ABORTED_BY_CONDITION => 'Прервано по условию',
            self::STATUS_ID_IS_SKIPPED => 'Пропущен',
        ];
        return Translate::translateArray($items);
    }
}
