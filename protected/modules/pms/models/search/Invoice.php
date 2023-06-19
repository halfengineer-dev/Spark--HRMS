<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\pms\models\search;

use app\modules\pms\models\Invoice as InvoiceModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\User;

/**
 * Invoice represents the model behind the search form about `app\modules\pms\models\Invoice`.
 */
class Invoice extends InvoiceModel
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

                    'currency_type_id',
                    'gst',
                    'transaction_type_id',
                    'type_id',
                    'state_id',
                    'milestone_id',
                    'company_id'
                ],
                'integer'
            ],
            [
                [
                    'amount',
                    'client_id',
                    'created_by_id',
                    'transaction'
                ],
                'string'
            ],
            [
                'client_id',
                'integer',
                'when' => function ($model) {
                    return is_numeric($model->client_id);
                }
            ],
            [
                'project_id',
                'integer',
                'when' => function ($model) {
                    return is_numeric($model->project_id);
                }
            ],
            [
                [
                    'invoiced_on',
                    'paid_on',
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
        $query = InvoiceModel::find()->alias("i")
            ->joinWith("client as cl")
            ->joinWith("project as p")
            ->joinWith("createdBy as cb");

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC
                ]
            ]
        ]);
        $query->andFilterWhere([
            'p.company_id' => \Yii::$app->user->company
        ]);
        if (! ($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'i.currency_type_id' => $this->currency_type_id,
            'i.gst' => $this->gst,
            'i.transaction_type_id' => $this->transaction_type_id,
            'i.type_id' => $this->type_id,
            'i.state_id' => $this->state_id,
            'i.milestone_id' => $this->milestone_id
        ]);
        $query->andFilterCompare('i.amount', $this->amount);
        $query->andFilterWhere([
            'like',
            'i.id',
            $this->id
        ]);
        $query->andFilterWhere([
            'like',
            'i.transaction',
            $this->transaction
        ]);
        $query->andFilterWhere([
            'like',
            'i.invoiced_on',
            $this->invoiced_on
        ]);

        $query->andFilterWhere([
            'like',
            'i.paid_on',
            $this->paid_on
        ])
            ->andFilterWhere([
            'like',
            'i.description',
            $this->description
        ])
            ->andFilterWhere([
            'like',
            'cb.full_name',
            $this->created_by_id
        ])
            ->andFilterWhere([
            'like',
            'i.created_on',
            $this->created_on
        ]);

        if (is_numeric($this->project_id)) {
            $query->andFilterWhere([
                'p.id' => $this->project_id
            ]);
        } else {
            $query->andFilterWhere([
                'like',
                'p.title',
                $this->project_id
            ]);
        }
        if (is_numeric($this->client_id)) {
            $query->andFilterWhere([
                'p.client_id' => $this->client_id
            ]);
        } else {

            $query->andFilterWhere([
                'like',
                'cl.name',
                $this->client_id
            ]);
        }
        return $dataProvider;
    }

    public function searchClient($params)
    {
        $query = InvoiceModel::find()->alias("i")
            ->joinWith("client as cl")
            ->joinWith("createdBy as cb");
        $query->select([
            'SUM(i.amount) as sum'
        ]);
        $query->groupBy([
            'client_id'
        ]);
        $query->orderBy('sum DESC');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC
                ]
            ]
        ]);
        return $dataProvider;
    }
}
