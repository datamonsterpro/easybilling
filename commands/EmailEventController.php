<?php

namespace app\commands;

use app\components\helpers\CurrencyHelper;
use app\components\helpers\DateHelper;
use app\components\helpers\JsonHelper;
use app\components\helpers\TextHelper;
use app\components\Logger;
use app\models\Customer;
use app\models\DuplicateCheck;
use app\models\EmailEvent;
use app\models\EmailEventLog;
use app\models\EmailEventUnfollowed;
use app\models\EventQueue;
use app\models\Subscription;
use app\models\WebhookLog;
use GuzzleHttp\Client;
use yii\console\Controller;
use yii\helpers\Html;

class EmailEventController extends Controller
{

    public function actionProcessEvent()
    {
        $models = EmailEvent::find()
            ->where(['is_active' => 1])
            ->all();

        Logger::trace('FOUND: ' . count($models));

        /**
         * @var $models EmailEvent[]
         */
        foreach ($models as $model) {
            $model->last_process_at = time();
            switch ($model->event_id) {
                case EmailEvent::EVENT_REGISTER:
                    $this->processRegister($model);
                    break;
                case EmailEvent::EVENT_BALANCE_IS_OVER:
                    $this->processBalanceIsOver($model);
                    break;
                case EmailEvent::EVENT_BALANCE_REPLENISHED:
                    $this->processBalanceReplenished($model);
                    break;
                case EmailEvent::EVENT_NOTIFICATION_OF_A_DEBIT_FROM_BALANCE:
                    $day = (int)date('j');
                    $hour = (int)date('G');
                    if ($model->day === $day && $model->hour === $hour) {
                        $this->processBalanceNotify($model);
                    } else {
                        Logger::warning('skip by date. Day need: ' . $model->day . ' / current - ' . $day . ', hour need: ' . $hour . ' / current - ' . $model->hour);
                    }
                    break;
            }
            $model->save();
        }

        Logger::trace('DONE');
    }

    public function actionProcessLog($id = null)
    {
        if ($id) {
            $models = EmailEventLog::find()
                ->where(['id' => $id])
                ->all();
        } else {
            $models = EmailEventLog::find()
                ->where(['status_id' => EmailEventLog::STATUS_ID_NEW])
                ->all();
        }

        Logger::trace('FOUND: ' . count($models));

        /**
         * @var $models EmailEventLog[]
         */
        foreach ($models as $model) {
            Logger::trace(' - ' . $model->id);
            $model->status_id = EmailEventLog::STATUS_ID_IN_PROCESSING;
            $model->save();

            $client = new Client();

            $data = [
                'id' => $model->id,
                'event' => [
                    'id' => $model->event_id,
                    'name' => EmailEvent::getEventList()[$model->event_id],
                ],
                'to' => [
                    'email' => $model->to_email,
                ],
                'subject' => $model->title,
                'body' => $model->body,
                'action' => 'email_event_log'
            ];

            $model->request_body = JsonHelper::encode($data);
            $model->save();


            $check = new DuplicateCheck();
            $check->user_id = $model->user_id;
            $check->project_id = $model->project_id;
            $check->content = JsonHelper::encode($data);
            $check->hash = DuplicateCheck::getHash($data);

            if ($check->save()) {
                $log = new WebhookLog();
                $log->user_id = $model->user_id;
                $log->project_id = $model->project_id;
                $log->url = $model->webhook_url;
                $log->request_body = JsonHelper::encode($data);
                $log->method = 'POST';
                $log->save();

                $r = $client->request('POST', $model->webhook_url, [
                    'json' => $data,
                    'http_errors' => false
                ]);
                $model->http_code = $r->getStatusCode();
                $content = $r->getBody()->getContents();
                $model->response_body = $content;
                if ($model->http_code === 200) {
                    $model->status_id = EmailEventLog::STATUS_ID_SUCCESS;
                    Logger::success(' - ' . $model->id);
                } else {
                    $model->http_error = $content;
                    $model->status_id = EmailEventLog::STATUS_ID_FAIL;
                    Logger::error(' - ' . $model->id);
                }

                $log->response_body = $content;
                $log->response_code = $model->http_code;
                $log->save();
            } else {
                $model->status_id = EmailEventLog::STATUS_ID_DUPLICATE;
                $model->save();
                Logger::error('- content already sent');
            }

            $model->processed_at = time();
            $model->save();
        }
        Logger::trace('DONE');
    }

    /**
     * @param $model EmailEvent
     * @return void
     */
    private function processRegister($model)
    {
        Logger::trace(__METHOD__);

        $limit = $model->limit;
        if (!$limit) {
            $limit = null;
        }

        $query = EventQueue::find()
            ->andWhere(
                [
                    'project_id' => $model->project_id,
                    'status_id' => EventQueue::STATUS_ID_NEW,
                    'event_id' => EventQueue::EVENT_REGISTER
                ]
            )
            ->andWhere(['>=', 'created_at', time() - 60 * 5]);

        $events = $query->all();

        Logger::trace('events: ' . count($events));

        /**
         * @var $events EventQueue[]
         */

        foreach ($events as $event) {
            $exists = EmailEventLog::find()
                ->where(
                    [
                        'project_id' => $model->project_id,
                        'customer_id' => $event->customer_id,
                        'event_id' => $model->event_id,
                        'day_created_at' => DateHelper::formatAsFrom(time())
                    ]
                )->one();

            if ($exists) {
                Logger::warning('Event already exists: ' . $event->id);
                $event->status_id = EventQueue::STATUS_ID_IS_SKIPPED;
                $event->save();
            } else {
                $customer = Customer::findOne($event->customer_id);
                if ($customer) {
                    $log = new EmailEventLog();
                    $log->user_id = $model->user_id;
                    $log->project_id = $model->project_id;
                    $log->customer_id = $customer->id;
                    $log->email_event_id = $model->id;
                    $log->event_id = $model->event_id;
                    $log->to_email = $customer->email;
                    $log->title = $this->macrosRender($customer, $model->title);
                    $log->body = $this->macrosRender($customer, $model->body);
                    $log->body = $this->addUnfollowLink($model, $customer, $log->body);
                    $log->webhook_url = $model->webhook_url;
                    $log->status_id = EmailEventLog::STATUS_ID_NEW;
                    if ($log->save()) {
                        $event->status_id = EventQueue::STATUS_ID_SUCCESS;
                    } else {
                        $event->status_id = EventQueue::STATUS_ID_FAIL;
                    }
                    $event->save();
                } else {
                    \Yii::error('Customer not found for event queue: ' . $event->id);
                }
            }
        }

    }

    private function processBalanceIsOver($model)
    {
        Logger::trace('processRegister');

        $limit = $model->limit;
        if (!$limit) {
            $limit = null;
        }

        $query = EventQueue::find()
            ->andWhere(
                [
                    'project_id' => $model->project_id,
                    'status_id' => EventQueue::STATUS_ID_NEW,
                    'event_id' => EventQueue::EVENT_BALANCE_IS_OVER
                ]
            )
            ->andWhere(['>=', 'created_at', time() - 60 * 5]);

        if ($limit) {
            $query->limit($limit);
        }

        $events = $query->all();

        Logger::trace('events: ' . count($events));

        /**
         * @var $events EventQueue[]
         */

        foreach ($events as $event) {
            Logger::trace('Customer: ' . $event->customer_id . ', event: ' . $event->id);
            $exists = EmailEventLog::find()
                ->where(
                    [
                        'project_id' => $model->project_id,
                        'customer_id' => $event->customer_id,
                        'event_id' => $model->event_id,
                        'day_created_at' => DateHelper::formatAsFrom(time())
                    ]
                )->one();

            if ($exists) {
                Logger::warning('Event already exists: ' . $event->id);
            } else {
                $customer = Customer::findOne($event->customer_id);
                if ($customer) {
                    $log = new EmailEventLog();
                    $log->user_id = $model->user_id;
                    $log->project_id = $model->project_id;
                    $log->customer_id = $customer->id;
                    $log->email_event_id = $model->id;
                    $log->event_id = $model->event_id;
                    $log->to_email = $customer->email;
                    $log->title = $this->macrosRender($customer, $model->title);
                    $log->body = $this->macrosRender($customer, $model->body);
                    $log->body = $this->addUnfollowLink($model, $customer, $log->body);
                    $log->webhook_url = $model->webhook_url;
                    $log->status_id = EmailEventLog::STATUS_ID_NEW;
                    if ($log->save()) {
                        $event->status_id = EventQueue::STATUS_ID_SUCCESS;
                    } else {
                        $event->status_id = EventQueue::STATUS_ID_FAIL;
                    }
                    $event->save();
                } else {
                    \Yii::error('Customer not found for event queue: ' . $event->id);
                }
            }
        }

    }

    private function processBalanceReplenished($model)
    {
        Logger::trace(__METHOD__);

        $limit = $model->limit;
        if (!$limit) {
            $limit = null;
        }

        $query = EventQueue::find()
            ->andWhere(
                [
                    'project_id' => $model->project_id,
                    'status_id' => EventQueue::STATUS_ID_NEW,
                    'event_id' => EventQueue::EVENT_BALANCE_REPLENISHED
                ]
            )
            ->andWhere(['>=', 'created_at', time() - 60 * 5]);

//        if ($model->getTestCustomersIdArray()) {
//            $query->andWhere(['in', 'id', $model->getTestCustomersIdArray()]);
//        }

//        if ($limit) {
//            $query->limit($limit);
//        }

        $events = $query->all();

        Logger::trace('events: ' . count($events));

        /**
         * @var $events EventQueue[]
         */

        foreach ($events as $event) {
            $exists = EmailEventLog::find()
                ->where(
                    [
                        'project_id' => $model->project_id,
                        'customer_id' => $event->customer_id,
                        'event_id' => $model->event_id,
                        'day_created_at' => DateHelper::formatAsFrom(time())
                    ]
                )->one();

            if ($exists) {
                Logger::warning('Event already exists: ' . $event->id);
                $event->status_id = EventQueue::STATUS_ID_IS_SKIPPED;
                $event->save();
            } else {
                $customer = Customer::findOne($event->customer_id);
                if ($customer) {
                    $log = new EmailEventLog();
                    $log->user_id = $model->user_id;
                    $log->project_id = $model->project_id;
                    $log->customer_id = $customer->id;
                    $log->email_event_id = $model->id;
                    $log->event_id = $model->event_id;
                    $log->to_email = $customer->email;
                    $log->title = $this->macrosRender($customer, $model->title);
                    $log->body = $this->macrosRender($customer, $model->body);
                    $log->body = $this->addUnfollowLink($model, $customer, $log->body);
                    $log->webhook_url = $model->webhook_url;
                    $log->status_id = EmailEventLog::STATUS_ID_NEW;
                    if ($log->save()) {
                        $event->status_id = EventQueue::STATUS_ID_SUCCESS;
                    } else {
                        $event->status_id = EventQueue::STATUS_ID_FAIL;
                    }
                    $event->save();
                } else {
                    \Yii::error('Customer not found for event queue: ' . $event->id);
                }
            }
        }

    }

    private function processBalanceNotify($model)
    {
        Logger::trace('processBalanceNotify');

        $limit = $model->limit;
        if (!$limit) {
            $limit = null;
        }

        $query = Customer::find()
            ->from('customer c')
            ->leftJoin('subscription s', 's.customer_id = c.id AND s.project_id = ' . $model->project_id)
            ->leftJoin('rate r', 's.rate_id = r.id AND r.project_id = ' . $model->project_id)
            ->andWhere(['c.project_id' => $model->project_id])
            ->andWhere(['>=', 'c.balance', 0])
            ->andWhere(['>', 'r.cost', 0])
            ->andWhere(['<=', 'c.created_at', time() - 86400 * 30])
            ->orderBy('c.id');

        if ($limit) {
            $query->limit($limit);
        }

        $customers = $query->all();

        Logger::trace('new customers: ' . count($customers));

        /**
         * @var $customers Customer[]
         */

        foreach ($customers as $customer) {
            $exists = EmailEventLog::find()
                ->where(
                    [
                        'project_id' => $model->project_id,
                        'customer_id' => $customer->id,
                        'event_id' => $model->event_id
                    ]
                )->one();

            if ($exists) {
                Logger::warning('Log already exists: ' . $customer->id);
            } else {
                $log = new EmailEventLog();
                $log->user_id = $model->user_id;
                $log->project_id = $model->project_id;
                $log->customer_id = $customer->id;
                $log->email_event_id = $model->id;
                $log->event_id = $model->event_id;
                $log->to_email = $customer->email;
                $log->title = $this->macrosRender($customer, $model->title);
                $log->body = $this->macrosRender($customer, $model->body);
                $log->body = $this->addUnfollowLink($model, $customer, $log->body);
                $log->webhook_url = $model->webhook_url;
                $log->status_id = EmailEventLog::STATUS_ID_NEW;
                $log->save();
            }
        }
    }

    /**
     * @param $customer Customer
     * @param $text
     * @return array|string|string[]
     */
    private function macrosRender($customer, $text)
    {
        $result = $text;

        if (TextHelper::hasText($text, '{{balance}}')) {
            if ($customer) {
                $balance = CurrencyHelper::formatAsCurrency($customer->balance, 0);
            } else {
                $balance = '{{render error}}';
            }
            $result = str_replace('{{balance}}', $balance, $result);
        }

        if (TextHelper::hasText($text, '{{rate_cost}}')) {
            $subcription = Subscription::findOne(['project_id' => $customer->project_id, 'customer_id' => $customer->id]);
            if ($subcription) {
                $rateCost = CurrencyHelper::formatAsCurrency($subcription->rate->cost, 0);
            } else {
                $rateCost = '{{render error}}';
            }
            $result = str_replace('{{rate_cost}}', $rateCost, $result);
        }

        if (TextHelper::hasText($text, '{{yyyy}}')) {
            $result = str_replace('{{yyyy}}', date('Y'), $result);
        }
        if (TextHelper::hasText($text, '{{mm}}')) {
            $result = str_replace('{{mm}}', date('m'), $result);
        }
        if (TextHelper::hasText($text, '{{dd}}')) {
            $result = str_replace('{{dd}}', date('d'), $result);
        }

        return $result;
    }

    /**
     * @param $event EmailEvent
     * @param $customer Customer
     * @param $body
     * @return mixed
     */
    private
    function addUnfollowLink($event, $customer, $body)
    {
        $result = $body;

        $url = 'https://api.easybilling.pro/email-event/unfollow?' . http_build_query(['event_id' => $event->id, 'customer_hash' => $customer->hash]);

        $result .= "\n\n" . Html::a('Отписаться от рассылки', $url, ['target' => '_blank']);

        return $result;
    }

}