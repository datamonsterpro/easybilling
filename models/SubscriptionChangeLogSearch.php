<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\SubscriptionChangeLog;

/**
 * SubscriptionChangeLogSearch represents the model behind the search form of `app\models\SubscriptionChangeLog`.
 */
class SubscriptionChangeLogSearch extends SubscriptionChangeLog
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'user_id', 'project_id', 'customer_id', 'action_id', 'product_id', 'product_instance_id', 'rate_id', 'created_at'], 'integer'],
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
        $query = SubscriptionChangeLog::find();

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
            'action_id' => $this->action_id,
            'product_id' => $this->product_id,
            'product_instance_id' => $this->product_instance_id,
            'rate_id' => $this->rate_id,
            'created_at' => $this->created_at,
        ]);

        return $dataProvider;
    }
}
