<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 *
 */
namespace app\modules\finance\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\finance\models\Transaction as TransactionModel;

/**
 * Transaction represents the model behind the search form about `app\modules\finance\models\Transaction`.
 */
class Transaction extends TransactionModel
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
                    'model_id',
                    'currency_id',
                    'type_id',
                    'state_id'
                ],
                'integer'
            ],
            [
                [
                    'title',
                    'account',
                    'ifsc',
                    'mobile',
                    'model_type',
                    'bank_id',
                    'amount',
                    'remarks',
                    'response',
                    'transaction',
                    'created_on',
                    'completed_on',
                    'created_by_id'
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
        $query = TransactionModel::find()->alias('t')->joinWith('createdBy as cb');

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
            't.model_id' => $this->model_id,
            't.currency_id' => $this->currency_id,
            't.type_id' => $this->type_id,
            't.state_id' => $this->state_id,
            't.bank_id' => $this->bank_id
        ]);

        $query->andFilterWhere([
            'like',
            't.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            't.title',
            $this->title
        ])
            ->andFilterWhere([
            'like',
            't.account',
            $this->account
        ])
            ->andFilterWhere([
            'like',
            't.ifsc',
            $this->ifsc
        ])
            ->andFilterWhere([
            'like',
            't.mobile',
            $this->mobile
        ])
            ->andFilterWhere([
            'like',
            't.model_type',
            $this->model_type
        ])
            ->andFilterWhere([
            'like',
            't.amount',
            $this->amount
        ])
        ->andFilterWhere([
            'like',
            'cb.full_name',
            $this->created_by_id
        ])
            ->andFilterWhere([
            'like',
            't.remarks',
            $this->remarks
        ])
            ->andFilterWhere([
            'like',
            't.response',
            $this->response
        ])
            ->andFilterWhere([
            'like',
            't.transaction',
            $this->transaction
        ])
            ->andFilterWhere([
            'like',
            't.created_on',
            $this->created_on
        ])
            ->andFilterWhere([
            'like',
            't.completed_on',
            $this->completed_on
        ]);

        return $dataProvider;
    }
}
