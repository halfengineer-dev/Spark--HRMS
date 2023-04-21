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
namespace app\modules\pms\models\search;

use app\modules\pms\models\Withdrawal as WithdrawalModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Withdrawal represents the model behind the search form about `app\modules\pms\models\Withdrawal`.
 */
class Withdrawal extends WithdrawalModel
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
                    'currency_type_id',
                    'company_id',
                    'type_id',
                    'state_id',
                    'invoice_id'
                ],
                'integer'
            ],
            [
                [
                    'transaction',
                    'detail',
                    'converted_on',
                    'created_on',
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
        $query = WithdrawalModel::find()->alias('w')->joinWith('createdBy as c');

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
            'w.currency_type_id' => $this->currency_type_id,
            'w.company_id' => $this->company_id,
            'w.type_id' => $this->type_id,
            'w.state_id' => $this->state_id,
            'w.invoice_id' => $this->invoice_id
        ]);

        $query->andFilterWhere([
            'like',
            'w.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'w.amount',
            $this->amount
        ])
            ->andFilterWhere([
            'like',
            'w.transaction',
            $this->transaction
        ])
            ->andFilterWhere([
            'like',
            'w.detail',
            $this->detail
        ])
            ->andFilterWhere([
            'like',
            'w.converted_on',
            $this->converted_on
        ])
            ->andFilterWhere([
            'like',
            'w.created_on',
            $this->created_on
        ])
            ->andFilterWhere([
            'like',
            'c.full_name',
            $this->created_by_id
        ]);

        return $dataProvider;
    }
}
