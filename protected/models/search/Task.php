<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\models\search;

use app\models\Task as TaskModel;
use app\models\User;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Task represents the model behind the search form about `app\models\Task`.
 */
class Task extends TaskModel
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
                    'progress_id',
                    'is_archived',
                    // 'estimated_time',
                    'actual_time',
                    'state_id',
                    'type_id',
                    'project_id',
                    'platform_id',
                    'test_request_id',
                    'duplicate_id'
                
                ],
                'integer'
            ],
            [
                [
                    'created_by_id',
                    'assign_to_id',
                    'priority_id',
                    'title',
                    'description',
                    'start_date',
                    'estimated_time',
                    'end_date',
                    'create_time',
                    'conclusion',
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
        $query = TaskModel::find()->alias('t')
            ->joinWith('project as p')
            ->joinWith('createdBy as u')
            ->joinWith('assign as a');
        
        if (! (User::isAdmin() && \Yii::$app->user->isAdminMode)) {
            $query->andWhere([
                'in',
                't.project_id',
                $this->isUserInTeam()
            ]);
        }
        if (\Yii::$app->controller->action->id == 'pending') {
            $query->andFilterWhere([
                'in',
                't.state_id',
                [
                    TaskModel::STATE_ASSIGNED,
                    TaskModel::STATE_INPROGRESS,
                    TaskModel::STATE_NEW,
                    TaskModel::STATE_UNDERREVIEW,
                    TaskModel::STATE_HOLD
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
        if (! ($this->load($params) && $this->validate())) {
            return $dataProvider;
        }
        
        $query->andFilterWhere([
            't.id' => $this->id,
            't.priority_id' => $this->priority_id,
            't.progress_id' => $this->progress_id,
            't.start_date' => $this->start_date,
            't.end_date' => $this->end_date,
            't.is_archived' => $this->is_archived,
            't.estimated_time' => $this->estimated_time,
            't.actual_time' => $this->actual_time,
            't.create_time' => $this->create_time,
            
            't.state_id' => $this->state_id,
            't.type_id' => $this->type_id,
            't.project_id' => $this->project_id,
            't.platform_id' => $this->platform_id,
            't.test_request_id' => $this->test_request_id,
            't.duplicate_id' => $this->duplicate_id,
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
            'p.title',
            $this->project_id
        ])
            ->andFilterWhere([
            'like',
            'u.full_name',
            $this->created_by_id
        ])
            ->andFilterWhere([
            'like',
            'a.full_name',
            $this->assign_to_id
        ]);
        
        return $dataProvider;
    }
}
