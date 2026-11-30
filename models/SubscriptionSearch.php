<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Subscription;

/**
 * SubscriptionSearch represents the model behind the search form of `app\models\Subscription`.
 */
class SubscriptionSearch extends Subscription
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'user_id', 'project_id', 'customer_id', 'product_id', 'product_instance_id', 'rate_id', 'is_free_period', 'free_period_end_date_at', 'free_period_processed_at', 'closed_at', 'expires_at', 'created_at', 'debiting_processed_at'], 'integer'],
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
        $query = Subscription::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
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
            'product_id' => $this->product_id,
            'product_instance_id' => $this->product_instance_id,
            'rate_id' => $this->rate_id,
            'is_free_period' => $this->is_free_period,
            'free_period_end_date_at' => $this->free_period_end_date_at,
            'free_period_processed_at' => $this->free_period_processed_at,
            'closed_at' => $this->closed_at,
            'expires_at' => $this->expires_at,
            'created_at' => $this->created_at,
        ]);

        return $dataProvider;
    }
}
