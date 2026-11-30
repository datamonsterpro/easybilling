<?php

namespace app\components\widgets;

use app\components\common\AppWidget;
use app\components\helpers\CurrencyHelper;
use app\components\helpers\TextHelper;
use app\components\Translate;
use app\models\Project;
use app\models\User;
use Yii;

/**
 * Class TopMenuWidget
 * @package app\components\widgets
 */
class TopMenuWidget extends AppWidget
{
    /**
     * @inheritDoc
     */
    public function run()
    {
        $items = [];
        $leftItems = [];
        $rightItems = [];

        if (Yii::$app->user->isGuest) {
            $items[] = ['label' => 'Вход', 'url' => ['/login'], 'options' => ['class' => 'btn btn-sm']];
            $items[] = [
                'label' => 'Регистрация',
                'url' => ['/register'],
                'options' => ['class' => 'btn btn-sm']
            ];

            $leftItems[] = [
                'label' => 'Настройка под ключ',
                'url' => ['/brief/'],
                'options' => ['class' => 'btn btn-sm']
            ];

//            $leftItems[] = [
//                'label' => 'Поиск по ИНН',
//                'url' => ['/legal-data/'],
//                'options' => ['class' => 'btn btn-sm']
//            ];

//            $leftItems[] = [
//                'label' => 'Сайты и контакты',
//                'url' => ['/domains/'],
//                'options' => ['class' => 'btn btn-sm']
//            ];

            $leftItems[] = [
                'label' => 'Каталог открытых данных',
                'items' => $this->getDataCatalog(),
                'options' => ['class' => 'btn btn-sm']
            ];

//            $leftItems[] = [
//                'label' => 'Youtube',
//                'url' => ['/youtube-video-stat/'],
//                'options' => ['class' => 'btn btn-sm']
//            ];
//
//            $leftItems[] = [
//                'label' => 'Telegram-каналы',
//                'url' => ['/tg-stat/'],
//                'options' => ['class' => 'btn btn-sm']
//            ];

            $leftItems[] = [
                'label' => 'Холодные рассылки',
                'url' => ['/cold-emails/'],
                'options' => ['class' => 'btn btn-sm']
            ];

            $leftItems[] = [
                'label' => 'Тарифы',
                'url' => ['/rates/'],
                'options' => ['class' => 'btn btn-sm']
            ];
        } else {
            $user = User::findOne($this->userId);
//            $items[] = ['label' => $this->getProjectLabel(), 'items' => $this->getProjects()];
            $items[] = ['label' => 'Проект ' . $user->customer_id];
            $items[] = ['label' => 'Выгрузка данных', 'url' => ['/user-query/']];
            $items[] = ['label' => 'Telegram-каналы', 'url' => ['/tg-stat/']];
            $items[] = ['label' => 'CRM', 'items' => $this->getCrmItems()];
            $items[] = ['label' => $this->getBalanceLabel(), 'items' => $this->getBalanceItems()];

            $rightItems[] = ['label' => $this->getAccountLabel(), 'items' => $this->getAccountItems()];

        }

        if (Yii::$app->user->isGuest) {
            $class = 'navbar-nav ml-auto';
        } else {
            $class = 'navbar-nav navbar-right mr-auto';
        }

        return $this->render('topMenuWidget', [
            'items' => $items,
            'class' => $class,
            'leftItems' => $leftItems,
            'rightItems' => $rightItems
        ]);
    }

    private function getBalanceLabel()
    {
        $value = User::getCurrentUser()->balance;
        return Translate::t('Баланс') . ': ' . CurrencyHelper::format($value);
    }

    private function getBalanceItems()
    {
        $result = [
            [
                'label' => 'Пополнить',
                'url' => '/billing/payment'
            ],
            [
                'label' => 'Применить промокод',
                'url' => '/billing/promocode'
            ],
        ];

        foreach ($result as $index => $item) {
            $result[$index]['label'] = Translate::t($item['label']);
        }

        return $result;
    }

    private function getCrmItems()
    {
        $result = [
            [
                'label' => 'Воронки',
                'url' => '/crm-pipeline'
            ],
            [
                'label' => 'Импорт статусов продаж',
                'url' => '/crm-import-file'
            ],
            [
                'label' => 'Статистика',
                'url' => '/crm-stat'
            ],
        ];

        foreach ($result as $index => $item) {
            $result[$index]['label'] = Translate::t($item['label']);
        }

        return $result;
    }

    private function getAccountLabel()
    {
        return TextHelper::fitText(User::getCurrentUser()->email, 14);
    }

    private function getDataCatalog()
    {
        $result = [
            [
                'label' => 'Сайты и контакты',
                'url' => '/domains/'
            ],
            [
                'label' => 'Youtube',
                'url' => '/youtube-video-stat/'
            ],
            [
                'label' => 'Telegram-каналы',
                'url' => ['/tg-stat/'],
            ],
            [
                'label' => 'Вакансии в Telegram',
                'url' => ['/tg-job/'],
            ],
        ];
        return $result;
    }

    private function getAccountItems()
    {
        $result = [
            [
                'label' => 'История платежей',
                'url' => '/billing/history'
            ],
            [
                'label' => 'Закрывающие документы',
                'url' => '/billing/docs'
            ],
            [
                'label' => 'Платежные реквизиты',
                'url' => '/details',
            ],
            [
                'label' => 'Выбрать тариф',
                'url' => '/rate'
            ],
            [
                'label' => 'Информация об аккаунте',
                'url' => '/account'
            ],
            '<div class="dropdown-divider"></div>',
            [
                'label' => 'Выход',
                'url' => '/logout'
            ],
        ];

        foreach ($result as $index => $item) {
            if (is_array($item)) {
                $result[$index]['label'] = Translate::t($item['label']);
            }
        }

        return $result;
    }

    private function getBaseList()
    {
        $result = [];

        $result[] = [
            'label' => 'Сайт и контакты по ключевым словам',
            'url' => '/project'
        ];
        $result[] = [
            'label' => 'Телеграм-каналы',
            'url' => '/tg-stat/'
        ];

        return $result;
    }

    /**
     * Get user projects
     * @return array
     */
    private function getProjects()
    {
        $result = [];

        /**
         * @var $projects Project[]
         */
        $projects = Project::find()
            ->where(['user_id' => User::getCurrentUser()->id])
            ->all();

        foreach ($projects as $project) {
            $result[] = [
                'label' => $project->name,
                'url' => $project->getSetCurrentUrl()
            ];
        }

        $result[] = '<div class="dropdown-divider"></div>';

        $result[] = [
            'label' => 'Список проектов',
            'url' => '/project'
        ];

        return $result;
    }

    /**
     * Get project label
     * @return string
     */
    private function getProjectLabel()
    {
        $project = Project::getCurrentProject();
        if ($project) {
            $result = '#' . $project->id . ' ' . TextHelper::fitText($project->name, 10);
        } else {
            $result = 'Проект не найден';
        }
        return $result;
    }


}