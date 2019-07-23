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
namespace app\modules\payroll\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\payroll\models\TransferItem as TransferItemModel;

/**
 * TransferItem represents the model behind the search form about `app\modules\payroll\models\TransferItem`.
 */
class TransferItem extends TransferItemModel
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
                    'account_number',
                    'type_id',
                    'state_id',
                    'employee_id',
                    'transfer_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'title',
                    'month',
                    'account_name',
                    'ifsc_code',
                    'bank_name',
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
        $query = TransferItemModel::find();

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
            'account_number' => $this->account_number,
            'type_id' => $this->type_id,
            'state_id' => $this->state_id,
            'employee_id' => $this->employee_id,
            'transfer_id' => $this->transfer_id,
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
            'month',
            $this->month
        ])
            ->andFilterWhere([
            'like',
            'account_name',
            $this->account_name
        ])
            ->andFilterWhere([
            'like',
            'ifsc_code',
            $this->ifsc_code
        ])
            ->andFilterWhere([
            'like',
            'bank_name',
            $this->bank_name
        ])
            ->andFilterWhere([
            'like',
            'created_on',
            $this->created_on
        ]);

        return $dataProvider;
    }
}
