<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\finance\models\search;

use app\modules\finance\models\Expense as ExpenseModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Expense represents the model behind the search form about `app\modules\finance\models\Expense`.
 */
class Expense extends ExpenseModel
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
                    'currency_id',
                    'amount',
                    'check_id',
                    'type_id',
                    'state_id',
                    'company_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'title',
                    'day',
                    'due_date',
                    'bill_file',
                    'check_file',
                    'check_no',
                    'description',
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
        $query = ExpenseModel::find();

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
            'currency_id' => $this->currency_id,
            'amount' => $this->amount,
            'check_id' => $this->check_id,
            'type_id' => $this->type_id,
            'state_id' => $this->state_id,
            'company_id' => $this->company_id,
            'created_by_id' => $this->created_by_id
        ]);

        $query->andFilterWhere([
            'like',
            'id',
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
            'due_date',
            $this->due_date
        ])
            ->andFilterWhere([
            'like',
            'bill_file',
            $this->bill_file
        ])
            ->andFilterWhere([
            'like',
            'check_file',
            $this->check_file
        ])
            ->andFilterWhere([
            'like',
            'check_no',
            $this->check_no
        ])
            ->andFilterWhere([
            'like',
            'description',
            $this->description
        ])
            ->andFilterWhere([
            'like',
            'created_on',
            $this->created_on
        ]);

        return $dataProvider;
    }
}
