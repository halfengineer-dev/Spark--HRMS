<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\pms\models\search;

use app\modules\pms\models\Project as ProjectModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\User;
use app\modules\pms\models\Team;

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
                    'progress_id',
                    'manager_id',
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
        $query = ProjectModel::find()->alias('t')
            ->joinWith('createdBy as u')
            ->joinWith('type as ty');
        
        if (! User::isAdmin()) {
            $query->andWhere([
                'in',
                't.id',
                Team::myProjects()
            ]);
        }
        //echo $query->createCommand()->rawSql;
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC
                ]
            ]
        ]);
        
        if (! ($this->load($params) /* && $this->validate() */)) {
            return $dataProvider;
        }
        
        $query->andFilterWhere([
            'client_id' => $this->client_id,
            'type_id' => $this->type_id,
            'is_public' => $this->is_public,
            'lead_id' => $this->lead_id,
            'old_project_id' => $this->old_project_id,
            'state_id' => $this->state_id,
            'company_id' => $this->company_id,
            // 'progress_id' => $this->progress_id,
            'manager_id' => $this->manager_id,
            'created_by_id' => $this->created_by_id
        ]);
        
        $query->andFilterCompare('progress_id', $this->progress_id);
        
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
            'description',
            $this->description
        ])
            ->andFilterWhere([
            'like',
            'is_archived',
            $this->is_archived
        ])
            ->andFilterWhere([
            'like',
            'planned_start_date',
            $this->planned_start_date
        ])
            ->andFilterWhere([
            'like',
            'planned_end_date',
            $this->planned_end_date
        ])
            ->andFilterWhere([
            'like',
            'actual_start_date',
            $this->actual_start_date
        ])
            ->andFilterWhere([
            'like',
            'actual_end_date',
            $this->actual_end_date
        ])
            ->andFilterWhere([
            'like',
            'conclusion',
            $this->conclusion
        ])
            ->andFilterWhere([
            'like',
            'avg_rate',
            $this->avg_rate
        ])
            ->andFilterWhere([
            'like',
            'total_time',
            $this->total_time
        ])
            ->andFilterWhere([
            'like',
            'created_on',
            $this->created_on
        ]);
        
        
        
        return $dataProvider;
    }
}
