<?php

namespace app\components\widgets;

use app\components\common\AppWidget;
use app\models\Project;
use app\models\User;
use Yii;

class LeftMenuWidget extends AppWidget
{

    public function run()
    {
        $user = User::findOne($this->userId);
        $items = [
            [
                'title' => 'Проекты',
                'items' => $this->getProjects()
            ],
            [
                'title' => 'Основное',
                'items' => [
                    [
                        'label' => 'Клиенты',
                        'url' => '/customer'
                    ],
                    [
                        'label' => 'Тарифы',
                        'url' => '/rate'
                    ],
                    [
                        'label' => 'Подписки',
                        'url' => '/subscription'
                    ],
                    [
                        'label' => 'Транзакции',
                        'url' => '/transaction'
                    ],
                    [
                        'label' => 'Обещанный платеж',
                        'url' => '/promised-payment'
                    ],
                    [
                        'label' => 'Обещанные платежи клиентов',
                        'url' => '/customer-promised-payment'
                    ],
                ]
            ],
            [
                'title' => 'Аналитика',
                'items' => [
                    [
                        'label' => 'Продуктовая аналитика',
                        'url' => '/audit/product'
                    ],
                    [
                        'label' => 'Технический аудит',
                        'url' => '/audit'
                    ],
                    [
                        'label' => 'Клики',
                        'url' => '/click'
                    ],
                ]
            ],
            [
                'title' => 'Продукты',
                'items' => [
                    [
                        'label' => 'Продукты',
                        'url' => '/product'
                    ],
                    [
                        'label' => 'Экземпляры продуктов',
                        'url' => '/product-instance'
                    ],
                    [
                        'label' => 'Скидки',
                        'url' => '/product-discount'
                    ],
                    [
                        'label' => 'Скидки клиентов',
                        'url' => '/customer-discount'
                    ],
                ]
            ],
            [
                'title' => 'Платежи',
                'items' => [
                    [
                        'label' => 'Методы оплаты картой',
                        'url' => '/card-payment-method'
                    ],
                    [
                        'label' => 'Методы оплаты на форме',
                        'url' => '/payment-form-method'
                    ],
                    [
                        'label' => 'Выставленные счета',
                        'url' => '/invoice-log'
                    ]
                ]
            ],
            [
                'title' => 'Документы для юрлиц',
                'items' => [
                    [
                        'label' => 'Закрывающие документы',
                        'url' => '/closing-doc'
                    ],
                    [
                        'label' => 'Выданные документы',
                        'url' => '/doc'
                    ],
                    [
                        'label' => 'Шаблоны',
                        'url' => '/doc-template'
                    ],
                    [
                        'label' => 'Макросы',
                        'url' => '/doc-macros'
                    ],
                ]
            ],
            [
                'title' => 'Email-рассылки',
                'items' => [
                    [
                        'label' => 'События',
                        'url' => '/email-event'
                    ],
                    [
                        'label' => 'Логи',
                        'url' => '/email-event-log'
                    ],
                    [
                        'label' => 'Отписки',
                        'url' => '/email-event-unfollowed'
                    ],
                ]
            ],
            [
                'title' => 'API',
                'items' => [
                    [
                        'label' => 'Токены',
                        'url' => '/access-token'
                    ],
                    [
                        'label' => 'Лог запросов',
                        'url' => '/api-request-log'
                    ],
                    [
                        'label' => 'Документация',
                        'url' => '/api-docs'
                    ],
                    [
                        'label' => 'Виджеты',
                        'url' => '/widget'
                    ]
                ]
            ],
            [
                'title' => 'Логи',
                'items' => [
                    [
                        'label' => 'Лог изменения подписок',
                        'url' => '/subscription-change-log'
                    ],
                    [
                        'label' => 'Лог изменения баланса',
                        'url' => '/balance-change-log'
                    ],
                    [
                        'label' => 'Очередь событий',
                        'url' => '/event-queue'
                    ],
                ]
            ],
            '-',
            [
                'title' => 'Аккаунт',
                'items' => [
                    [
                        'label' => 'Выйти (' . $user->email . ')',
                        'url' => '/logout'
                    ]
                ]
            ],
        ];
        return $this->render('leftMenuWidget', ['items' => $items]);
    }

    private function getProjects()
    {
        $result = [];
        $models = Project::find()->where(['user_id' => $this->userId])->all();
        foreach ($models as $model) {
            $result[] = [
                'label' => $model->name,
                'url' => '/project/set-current?id=' . $model->id,
                'is_active' => $model->id === $this->projectId,
            ];
        }
        $result[] = '-';
        $result[] = [
            'label' => 'Список проектов',
            'url' => '/project/',
        ];
        $result[] = [
            'label' => 'Аналитика проектов',
            'url' => '/audit/global',
        ];
        return $result;
    }

}