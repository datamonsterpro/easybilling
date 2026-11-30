<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\CustomerDiscount;

/**
 * CustomerDiscountSearch represents the model behind the search form of `app\models\CustomerDiscount`.
 */
class CustomerDiscountSearch extends CustomerDiscount
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'user_id', 'project_id', 'customer_id', 'product_id', 'rate_id', 'discount_percent', 'discount_amount', 'expires_at', 'created_at'], 'integer'],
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
        $query = CustomerDiscount::find();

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
            'rate_id' => $this->rate_id,
            'discount_percent' => $this->discount_percent,
            'discount_amount' => $this->discount_amount,
            'expires_at' => $this->expires_at,
            'created_at' => $this->created_at,
        ]);

        return $dataProvider;
    }
}
