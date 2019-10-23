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
                    'type_id'
                ],
                'integer'
            ],
            [
                [
                    'created_by_id',
                    'goal_id'
            ],
                'string'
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
        $query = MyModel::find()->alias('m')
        ->joinWith('createdBy as cb')
        ->joinWith('goal as g');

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
            'm.state_id' => $this->state_id,
            'type_id' => $this->type_id
        ]);

        $query->andFilterWhere([
            'like',
            'm.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'm.others',
            $this->others
        ])
            ->andFilterWhere([
            'like',
            'm.training_required',
            $this->training_required
        ])
            ->andFilterWhere([
            'like',
            'm.data',
            $this->data
        ])
            ->andFilterWhere([
            'like',
            'm.new_skill',
            $this->new_skill
        ])
            ->andFilterWhere([
            'like',
            'm.proactive_action',
            $this->proactive_action
        ])
            ->andFilterWhere([
            'like',
            'm.manager_review',
            $this->manager_review
        ])
            ->andFilterWhere([
            'like',
            'm.suggestion',
            $this->suggestion
        ])
            ->andFilterWhere([
            'like',
            'g.title',
            $this->goal_id
        ])
            ->andFilterWhere([
            'like',
            'cb.full_name',
            $this->created_by_id
        ])
            ->andFilterWhere([
            'like',
            'm.created_on',
            $this->created_on
        ]);

        return $dataProvider;
    }
}
