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

namespace app\modules\review\models\search;

use app\modules\review\models\My as MyModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * My represents the model behind the search form about `app\modules\review\models\My`.
 */
class My extends MyModel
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
                    'performance',
                    'workload',
                    'training_ability',
                    'attitude',
                    'communication',
                    'punctuality',
                    'manegerial_ability',
                    'state_id',
                    'type_id',
                    'goal_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'others',
                    'training_required',
                    'data',
                    'new_skill',
                    'proactive_action',
                    'manager_review',
                    'suggestion',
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
        $query = MyModel::find();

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
            'performance' => $this->performance,
            'workload' => $this->workload,
            'training_ability' => $this->training_ability,
            'attitude' => $this->attitude,
            'communication' => $this->communication,
            'punctuality' => $this->punctuality,
            'manegerial_ability' => $this->manegerial_ability,
            'state_id' => $this->state_id,
            'type_id' => $this->type_id,
            'goal_id' => $this->goal_id,
            'created_by_id' => $this->created_by_id
        ]);

        $query->andFilterWhere([
            'like',
            'id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'others',
            $this->others
        ])
            ->andFilterWhere([
            'like',
            'training_required',
            $this->training_required
        ])
            ->andFilterWhere([
            'like',
            'data',
            $this->data
        ])
            ->andFilterWhere([
            'like',
            'new_skill',
            $this->new_skill
        ])
            ->andFilterWhere([
            'like',
            'proactive_action',
            $this->proactive_action
        ])
            ->andFilterWhere([
            'like',
            'manager_review',
            $this->manager_review
        ])
            ->andFilterWhere([
            'like',
            'suggestion',
            $this->suggestion
        ])
            ->andFilterWhere([
            'like',
            'created_on',
            $this->created_on
        ]);

        return $dataProvider;
    }
}
