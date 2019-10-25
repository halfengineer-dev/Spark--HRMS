<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\finance\models\search;

use app\modules\finance\models\BankSummary as BankSummaryModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * BankSummary represents the model behind the search form about `app\modules\finance\models\BankSummary`.
 */
class BankSummary extends BankSummaryModel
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
                    'amount',
                    'type_id',
                    'state_id',
                    'bank_account_id'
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
                    'title',
                    'day',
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
        $query = BankSummaryModel::find()->alias('b')
            ->joinwith('currency as c')
            ->joinwith('createdBy as cb');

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
            'amount' => $this->amount,
            'b.type_id' => $this->type_id,
            'b.state_id' => $this->state_id,
            'bank_account_id' => $this->bank_account_id
        ]);

        $query->andFilterWhere([
            'like',
            'b.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'title',
            $this->title
        ])
            ->andFilterWhere([
            'like',
            'day',
            $this->day
        ])
            ->andFilterWhere([
            'like',
            'b.created_on',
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
