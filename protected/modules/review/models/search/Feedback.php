<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\review\models\search;

use app\modules\review\models\Feedback as FeedbackModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Feedback represents the model behind the search form about `app\modules\review\models\Feedback`.
 */
class Feedback extends FeedbackModel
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
                    'skill',
                    'hardwork',
                    'workload',
                    'training_ability',
                    'attitude',
                    'communication',
                    'punctuality',
                    'manegerial_ability',
                    'type_id',
                    'state_id',
                    'manager_id',
                    'department_id',
                    'rating',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'month_year',
                    'goal_id',
                    'comment',
                    'others',
                    'training_required',
                    'data',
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
        $query = FeedbackModel::find();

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
            'skill' => $this->skill,
            'hardwork' => $this->hardwork,
            'workload' => $this->workload,
            'training_ability' => $this->training_ability,
            'attitude' => $this->attitude,
            'communication' => $this->communication,
            'punctuality' => $this->punctuality,
            'manegerial_ability' => $this->manegerial_ability,
            'type_id' => $this->type_id,
            'state_id' => $this->state_id,
            'goal_id' => $this->goal_id,
            'manager_id' => $this->manager_id,
            'department_id' => $this->department_id,
            'rating' => $this->rating,
            'created_by_id' => $this->created_by_id
        ]);

        $query->andFilterWhere([
            'like',
            'id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'month_year',
            $this->month_year
        ])
            ->andFilterWhere([
            'like',
            'comment',
            $this->comment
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
            'created_on',
            $this->created_on
        ]);

        return $dataProvider;
    }
}
