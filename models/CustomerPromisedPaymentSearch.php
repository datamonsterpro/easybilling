<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\CustomerPromisedPayment;

/**
 * CustomerPromisedPaymentSearch represents the model behind the search form of `app\models\CustomerPromisedPayment`.
 */
class CustomerPromisedPaymentSearch extends CustomerPromisedPayment
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'user_id', 'project_id', 'customer_id', 'status_id', 'expires_at', 'created_at', 'closed_at'], 'integer'],
            [['amount'], 'number'],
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
        $query = CustomerPromisedPayment::find();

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
            'status_id' => $this->status_id,
            'amount' => $this->amount,
            'expires_at' => $this->expires_at,
            'created_at' => $this->created_at,
            'closed_at' => $this->closed_at,
        ]);

        return $dataProvider;
    }
}
