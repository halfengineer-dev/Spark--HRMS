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
                    'rating',
                    'overall_rating'
                ],
                'integer'
            ],
            [
                [
                    'manager_id',
                    'created_by_id',
                    'department_id'
                ],
                'string'
            ],
            [
                'goal_id',
                'integer',
                'when' => function ($model) {
                    return is_numeric($model->goal_id);
                }
            ],
            [
                [
                    'month_year',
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
        $query = FeedbackModel::find()->alias('f')
            ->joinWith('manager as m')
            ->joinWith('createdBy as cb')
            ->joinWith('goal as g')
            ->joinWith('department as d')
            ->joinWith('goal.user as goalUser');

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
            'f.performance' => $this->performance,
            'f.skill' => $this->skill,
            'f.hardwork' => $this->hardwork,
            'f.workload' => $this->workload,
            'f.training_ability' => $this->training_ability,
            'f.attitude' => $this->attitude,
            'f.communication' => $this->communication,
            'f.punctuality' => $this->punctuality,
            'f.manegerial_ability' => $this->manegerial_ability,
            'f.type_id' => $this->type_id,
            'f.state_id' => $this->state_id,
            'f.rating' => $this->rating
        ]);

        $query->andFilterWhere([
            'like',
            'f.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'f.month_year',
            $this->month_year
        ])
            ->andFilterWhere([
            'like',
            'f.comment',
            $this->comment
        ])
            ->andFilterWhere([
            'like',
            'f.others',
            $this->others
        ])
            ->andFilterWhere([
            'like',
            'f.training_required',
            $this->training_required
        ])
            ->andFilterWhere([
            'like',
            'f.data',
            $this->data
        ])
            ->andFilterWhere([
            'like',
            'f.created_on',
            $this->created_on
        ])
            ->andFilterWhere([
            'like',
            'm.full_name',
            $this->manager_id
        ])
            ->andFilterWhere([
            'like',
            'cb.full_name',
            $this->created_by_id
        ])
//             ->andFilterWhere([
//             'like',
//             'f.overall_rating',
//             $this->skill + $this->hardwork + $this->performance / 3
//         ])
            ->andFilterWhere([
            'like',
            'd.title',
            $this->department_id
        ]);
        if (is_numeric($this->goal_id)) {
            $query->andFilterWhere([
                'g.id' => $this->goal_id
            ]);
        } else {
            $query->andFilterWhere([
                'like',
                'g.title',
                $this->goal_id
            ]);
        }

        return $dataProvider;
    }
}
