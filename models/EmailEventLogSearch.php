<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\EmailEventLog;

/**
 * EmailEventLogSearch represents the model behind the search form of `app\models\EmailEventLog`.
 */
class EmailEventLogSearch extends EmailEventLog
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'user_id', 'project_id', 'customer_id', 'email_event_id', 'event_id', 'status_id', 'http_code', 'created_at', 'processed_at'], 'integer'],
            [['to_email', 'title', 'body', 'webhook_url', 'request_body', 'http_error', 'response_body', 'external_task_id'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     * @param string|null $formName Form name to be used into `->load()` method.
     *
     * @return ActiveDataProvider
     */
    public function search($params, $formName = null)
    {
        $query = EmailEventLog::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]],
        ]);

        $this->load($params, $formName);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'user_id' => $this->user_id,
            'project_id' => $this->project_id,
            'customer_id' => $this->customer_id,
            'email_event_id' => $this->email_event_id,
            'event_id' => $this->event_id,
            'status_id' => $this->status_id,
            'http_code' => $this->http_code,
            'created_at' => $this->created_at,
            'processed_at' => $this->processed_at,
        ]);

        $query->andFilterWhere(['like', 'to_email', $this->to_email])
            ->andFilterWhere(['like', 'title', $this->title])
            ->andFilterWhere(['like', 'body', $this->body])
            ->andFilterWhere(['like', 'webhook_url', $this->webhook_url])
            ->andFilterWhere(['like', 'request_body', $this->request_body])
            ->andFilterWhere(['like', 'http_error', $this->http_error])
            ->andFilterWhere(['like', 'response_body', $this->response_body])
            ->andFilterWhere(['like', 'external_task_id', $this->external_task_id]);

        return $dataProvider;
    }
}
