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
use app\modules\finance\models\Cheque as ChequeModel;

/**
 * Cheque represents the model behind the search form about `app\modules\finance\models\Cheque`.
 */
class Cheque extends ChequeModel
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
                    'is_payee',
                    'expense_id',
                    'check_no',
                    'type_id',
                    'state_id'
                ],
                'integer'
            ],
            [
                [
                    'company_id',
                    'created_by_id'
                ],
                'string'
            ],
            [
                [
                    'issued_to',
                    'image_file',
                    'date',
                    'content',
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
        $query = ChequeModel::find()->alias('h')
            ->joinWith('company as c')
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
            'h.amount' => $this->amount,

            'h.is_payee' => $this->is_payee,
            'h.expense_id' => $this->expense_id,
            'h.check_no' => $this->check_no,
            'h.type_id' => $this->type_id,
            'h.state_id' => $this->state_id
        ]);

        $query->andFilterWhere([
            'like',
            'h.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'h.issued_to',
            $this->issued_to
        ])
            ->andFilterWhere([
            'like',
            'h.image_file',
            $this->image_file
        ])
            ->andFilterWhere([
            'like',
            'h.date',
            $this->date
        ])
            ->andFilterWhere([
            'like',
            'h.content',
            $this->content
        ])
            ->andFilterWhere([
            'like',
            'h.created_on',
            $this->created_on
        ])
            ->andFilterWhere([
            'like',
            'c.title',
            $this->company_id
        ])
            ->andFilterWhere([
            'like',
            'cb.full_name',
            $this->created_by_id
        ]);

        return $dataProvider;
    }
}
