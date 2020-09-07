<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\finance\models\search;

use app\modules\finance\models\Projection as ProjectionModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Projection represents the model behind the search form about `app\modules\finance\models\Projection`.
 */
class Projection extends ProjectionModel
{

    /**
     *
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [
                [
                    'id',
                    'income',
                    'expense',
                    'new_orders',
                    'state_id',
                    'company_id'
                ],
                'integer'
            ],
            [
                [
                    'currency_id',
                    'created_by_id'
                ],
                'string'
            ],
            [
                [
                    'date',
                    'created_on'
                ],
                'safe'
            ]
        ];
    }

    /**
     *
     * @inheritdoc
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    public function beforeValidate()
    {
        return true;
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = ProjectionModel::find()->alias('p')
            ->joinWith('currency as c')
            ->joinWith('createdBy as cb');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC
                ]
            ]
        ]);

        if (! ($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'p.income' => $this->income,
            'p.expense' => $this->expense,
            'p.new_orders' => $this->new_orders,
            'p.state_id' => $this->state_id,
            'p.company_id' => $this->company_id
        ]);

        $query->andFilterWhere([
            'like',
            'p.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'p.date',
            $this->date
        ])
            ->andFilterWhere([
            'like',
            'p.created_on',
            $this->created_on
        ])
            ->andFilterWhere([
            'like',
            'c.name',
            $this->currency_id
        ])
            ->andFilterWhere([
            'like',
            'cb.full_name',
            $this->created_by_id
        ]);

        return $dataProvider;
    }
}
