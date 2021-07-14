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
namespace app\modules\employee\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\employee\models\Bond as BondModel;

/**
 * Bond represents the model behind the search form about `app\modules\employee\models\Bond`.
 */
class Bond extends BondModel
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
                    'type_id',
                    'state_id'
                ],
                'integer'
            ],
            [
                [
                    'amount',
                    'valid_till',
                    'cheque_no',
                    'terms',
                    'document_file',
                    'created_on',
                    'employee_id',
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
        $query = BondModel::find()->alias('b')
            ->joinWith('employee as e')
            ->joinWith('createdBy as c');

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
            'b.type_id' => $this->type_id,
            'b.state_id' => $this->state_id
        ]);

        $query->andFilterWhere([
            'like',
            'b.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'b.amount',
            $this->amount
        ])
            ->andFilterWhere([
            'like',
            'b.valid_till',
            $this->valid_till
        ])
            ->andFilterWhere([
            'like',
            'b.cheque_no',
            $this->cheque_no
        ])
            ->andFilterWhere([
            'like',
            'b.terms',
            $this->terms
        ])
            ->andFilterWhere([
            'like',
            'b.created_on',
            $this->created_on
        ])
            ->andFilterWhere([
            'like',
            'e.full_name',
            $this->employee_id
        ])
            ->andFilterWhere([
            'like',
            'c.full_name',
            $this->created_by_id
        ]);

        return $dataProvider;
    }
}
