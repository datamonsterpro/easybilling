<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\CardPaymentMethod;

/**
 * CardPaymentMethodSearch represents the model behind the search form of `app\models\CardPaymentMethod`.
 */
class CardPaymentMethodSearch extends CardPaymentMethod
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'user_id', 'project_id', 'is_active', 'service_id', 'created_at'], 'integer'],
            [['shop_id', 'token', 'name'], 'safe'],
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
        $query = CardPaymentMethod::find();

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
            'is_active' => $this->is_active,
            'service_id' => $this->service_id,
            'created_at' => $this->created_at,
        ]);

        $query->andFilterWhere(['like', 'shop_id', $this->shop_id])
            ->andFilterWhere(['like', 'token', $this->token])
            ->andFilterWhere(['like', 'name', $this->name]);

        return $dataProvider;
    }
}
