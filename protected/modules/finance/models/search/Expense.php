<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\finance\models\search;

use app\modules\finance\models\Expense as ExpenseModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\User;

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
                    'amount',
                    'check_id',
                    'state_id',
                    'vendor_id',
                    'recurring_type_id'
                ],
                'integer'
            ],
            [
                [
                    'currency_id',
                    'type_id',
                    'created_by_id',
                    'invoice_no',
                    'company_id'
                ],
                'string'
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
        $query = ExpenseModel::find()->alias('e')
            ->joinWith('currency as c')
            ->joinWith('type as t')
            ->joinWith('createdBy as cb')
            ->joinWith('company as cm');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC
                ]
            ]
        ]);
        $query->andFilterWhere([
            'like',
            'e.company_id',
            \Yii::$app->user->company
        ]);

        if (! ($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'e.amount' => $this->amount,
            'e.check_id' => $this->check_id,
            'e.state_id' => $this->state_id,
            'e.type_id' => $this->type_id,
            'e.recurring_type_id' => $this->recurring_type_id,
            'e.vendor_id' => $this->vendor_id
        ]);

        $query->andFilterWhere([
            'like',
            'e.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'e.title',
            $this->title
        ])
            ->andFilterWhere([
            'like',
            'e.day',
            $this->day
        ])
            ->andFilterWhere([
            'like',
            'e.due_date',
            $this->due_date
        ])
            ->andFilterWhere([
            'like',
            'e.bill_file',
            $this->bill_file
        ])
            ->andFilterWhere([
            'like',
            'check_file',
            $this->check_file
        ])
            ->andFilterWhere([
            'like',
            'e.check_no',
            $this->check_no
        ])
            ->andFilterWhere([
            'like',
            'e.description',
            $this->description
        ])
            ->andFilterWhere([
            'like',
            'e.created_on',
            $this->created_on
        ])
            ->andFilterWhere([
            'like',
            'c.name',
            $this->currency_id
        ])
            ->andFilterWhere([
            'like',
            'cm.title',
            $this->company_id
        ])
            ->andFilterWhere([
            'like',
            'cb.full_name',
            $this->created_by_id
        ])
            ->andFilterWhere([
            'like',
            'e.invoice_no',
            $this->invoice_no
        ]);

        return $dataProvider;
    }
}
