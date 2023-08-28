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
namespace app\modules\overtime\models\search;

use app\modules\overtime\models\Employee as EmployeeModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Employee represents the model behind the search form about `app\modules\overtime\models\Employee`.
 */
class Employee extends EmployeeModel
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
                    'is_payable',
                    'state_id',
                    'type_id'
                ],
                'integer'
            ],
            [
                [
                    'in_time',
                    'record_id',
                    'out_time',
                    'user_id',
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
        $query = EmployeeModel::find()->alias('e')
            ->joinWith('createdBy as u')
            ->joinWith('record as r');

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
            'e.is_payable' => $this->is_payable,
            'e.state_id' => $this->state_id,
            'e.type_id' => $this->type_id
        ]);

        $query->andFilterWhere([
            'like',
            'e.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'e.in_time',
            $this->in_time
        ])
            ->andFilterWhere([
            'like',
            'e.out_time',
            $this->out_time
        ])
            ->andFilterWhere([
            'like',
            'r.title',
            $this->record_id
        ])
            ->andFilterWhere([
            'like',
            'u.full_name',
            $this->user_id
        ])
            ->andFilterWhere([
            'like',
            'u.full_name',
            $this->created_by_id
        ])
            ->andFilterWhere([
            'like',
            'e.created_on',
            $this->created_on
        ]);

        return $dataProvider;
    }
}
