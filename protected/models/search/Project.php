<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\models\search;

use app\models\Project as ProjectModel;
use app\models\ProjectTeam;
use app\models\User;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Project represents the model behind the search form about `app\models\Project`.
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
                    'state_id',
                    'company_id',
                    'progress_id',
                    'is_public',
                    'is_archived'
                
                ],
                'integer'
            ],
            [
                [
                    'type_id',
                    'created_by_id',
                    'title',
                    'description',
                    'planned_start_date',
                    'planned_end_date',
                    'actual_start_date',
                    'actual_end_date',
                    'conclusion',
                    'avg_rate',
                    'total_time',
                    'created_on',
                    'updated_on'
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
        
   
            if (!( User::isAdmin() &&  \Yii::$app->user->isAdminMode)) {
                $query->andFilterWhere([
                    'in',
                    't.id',
                    $this->isUserInTeam()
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
        
        if (! ($this->load($params) && $this->validate())) {
            return $dataProvider;
        }
        
        $query->andFilterWhere([
            't.id' => $this->id,
            't.state_id' => $this->state_id,
            't.planned_start_date' => $this->planned_start_date,
            't.planned_end_date' => $this->planned_end_date,
            't.actual_start_date' => $this->actual_start_date,
            't.actual_end_date' => $this->actual_end_date,
            't.company_id' => $this->company_id,
            't.progress_id' => $this->progress_id,
            't.is_public' => $this->is_public,
            't.is_archived' => $this->is_archived,
            't.created_on' => $this->created_on,
            't.updated_on' => $this->updated_on
        ]);
        
        $query->andFilterWhere([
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
            't.conclusion',
            $this->conclusion
        ])
            ->andFilterWhere([
            'like',
            't.avg_rate',
            $this->avg_rate
        ])
            ->andFilterWhere([
            'like',
            't.total_time',
            $this->total_time
        ])
            ->andFilterWhere([
            'like',
            'u.full_name',
            $this->created_by_id
        ])
            ->andFilterWhere([
            'like',
            'ty.title',
            $this->type_id
        ]);
        
        return $dataProvider;
    }

    public function getTeamProjectId()
    {
        $pid = [];
        $ids = ProjectTeam::find()->where([
            'user_id' => \Yii::$app->user->id
        ])->all();
        
        if (! empty($ids)) {
            foreach ($ids as $id) {
                $pid[] = $id->project_id;
            }
        }
        return $pid;
    }
}
