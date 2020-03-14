<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\qa\models\search;

use app\models\User;
use app\modules\qa\models\Request as RequestModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Request represents the model behind the search form about `app\modules\qa\models\Request`.
 */
class Request extends RequestModel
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
                    'state_id',
                    'type_id',
                    'priority_id',
                    'progress_id',
                    'actual_time'
                ],
                'integer'
            ],
            [
                [
                    'platform_id',
                    'test_plan_id',
                    'created_by_id',
                    'assign_to_id'
                ],
                'string'
            ],
            [
                'project_id',
                'integer',
                'when' => function ($model) {
                    return is_numeric($model->project_id);
                }
            ],
            [
                [
                    'title',
                    'description',
                    'build_path',
                    'build_access',
                    'check_date',
                    'planned_start_date',
                    'planned_end_date',
                    'start_date',
                    'end_date',
                    'estimated_time',
                    'result',
                    'created_on',
                    'update_time',
                    'project_id'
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
        $query = RequestModel::find()->alias("r")
            ->joinWith('project as p')
            ->joinWith('createdBy as cb')
            ->joinWith('assignTo as at');

        if (! User::hasRankGreaterThan('1000') && empty($this->project_id)) {
            $query->orWhere([
                'or',
                [
                    'r.assign_to_id' => \Yii::$app->user->id
                ],
                [
                    'r.created_by_id' => \Yii::$app->user->id
                ]
            ]);
        }
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'state_id' => SORT_ASC,
                    'id' => SORT_DESC
                ]
            ]
        ]);

        if (! ($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'r.platform_id' => $this->platform_id,
            'r.test_plan_id' => $this->test_plan_id,
            'r.state_id' => $this->state_id,
            'r.type_id' => $this->type_id,
            'r.priority_id' => $this->priority_id,
            'r.progress_id' => $this->progress_id,
            'r.actual_time' => $this->actual_time,
            'r.estimated_time' => $this->estimated_time
        ]);

        $query->andFilterWhere([
            'like',
            'r.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'r.title',
            $this->title
        ])
            ->andFilterWhere([
            'like',
            'r.description',
            $this->description
        ])
            ->andFilterWhere([
            'like',
            'r.build_path',
            $this->build_path
        ])
            ->andFilterWhere([
            'like',
            'r.build_access',
            $this->build_access
        ])
            ->andFilterWhere([
            'like',
            'r.check_date',
            $this->check_date
        ])
            ->andFilterWhere([
            'like',
            'r.planned_start_date',
            $this->planned_start_date
        ])
            ->andFilterWhere([
            'like',
            'r.planned_end_date',
            $this->planned_end_date
        ])
            ->andFilterWhere([
            'like',
            'r.result',
            $this->result
        ])
            ->andFilterWhere([
            'like',
            'r.created_on',
            $this->created_on
        ])
            ->andFilterWhere([
            'like',
            'cb.full_name',
            $this->created_by_id
        ])
            ->andFilterWhere([
            'like',
            'at.full_name',
            $this->assign_to_id
        ])
            ->andFilterWhere([
            'like',
            'r.update_time',
            $this->update_time
        ]);
        if (is_numeric($this->project_id)) {
            $query->andFilterWhere([
                'p.id' => $this->project_id
            ]);
        } else {
            $query->andFilterWhere([
                'like',
                'p.title',
                $this->project_id
            ]);
        }

        return $dataProvider;
    }
}
