<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\pms\models\search;

use app\models\User;
use app\modules\pms\models\Project as ProjectModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Project represents the model behind the search form about `app\modules\pms\models\Project`.
 */
class Project extends ProjectModel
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
                    'client_id',
                    'type_id',
                    'is_public',
                    'lead_id',
                    'old_project_id',
                    'state_id',
                    'company_id',
                    'priority_id',
                    'progress_id',
                    'platform',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'title',
                    'description',
                    'is_archived',
                    'planned_start_date',
                    'planned_end_date',
                    'actual_start_date',
                    'actual_end_date',
                    'conclusion',
                    'avg_rate',
                    'total_time',
                    'created_on',
                    'manager_id'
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
        $query = ProjectModel::find()->alias('t')
            ->joinWith('createdBy as u')
            ->joinWith('type as ty')
            ->joinWith('company as c')
            ->joinWith('manager as m');
        // ->joinWith('projectPlatforms as pl');
        // if (! User::isAdmin()) {
        // $query->andWhere([
        // 'not in',
        // 't.type_id',
        // [
        // 5,
        // 6
        // ]
        // ]);
        // }
        if (! User::hasRankGreaterThan(10000)) {
            $query->andWhere([
                'is_archived' => self::IS_NOT_ARCHIVED
            ]);
            $query->andWhere([
                'not in',
                't.state_id',
                [
                    self::STATE_FAILED,
                    self::STATE_CLOSED
                ]
            ]);
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC
                ]
            ]
        ]);
        $query->andFilterWhere([
            'like',
            't.company_id',
            \Yii::$app->user->company
        ]);

        if (! ($this->load($params) /* && $this->validate() */)) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            't.client_id' => $this->client_id,
            't.is_public' => $this->is_public,
            't.lead_id' => $this->lead_id,
            't.priority_id' => $this->priority_id,
            't.old_project_id' => $this->old_project_id,
            't.state_id' => $this->state_id,
            't.progress_id' => $this->progress_id
        ]);

        $query->andFilterWhere([
            'like',
            't.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            't.title',
            $this->title
        ])
            ->andFilterWhere([
            'like',
            't.description',
            $this->description
        ])
            ->andFilterWhere([
            'like',
            'c.id',
            $this->company_id
        ])
            ->andFilterWhere([
            'like',
            'm.full_name',
            $this->manager_id
        ])
            ->andFilterWhere([
            'like',
            't.planned_end_date',
            $this->planned_end_date
        ])
            ->andFilterWhere([
            'like',
            'ty.title',
            $this->type_id
        ])
            ->andFilterWhere([
            'like',
            't.actual_end_date',
            $this->actual_end_date
        ])
            ->andFilterWhere([
            'like',
            't.avg_rate',
            $this->avg_rate
        ])
            ->andFilterWhere([
            'like',
            't.created_on',
            $this->created_on
        ]);

        if ($this->platform) {
            $query->joinWith('projectPlatforms as pl');
            $query->andFilterWhere([
                'like',
                'pl.type_id',
                $this->platform
            ]);
        }
        return $dataProvider;
    }
}
