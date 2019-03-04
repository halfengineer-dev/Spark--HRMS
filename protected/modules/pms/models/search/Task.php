<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\pms\models\search;

use app\modules\pms\models\Task as TaskModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\User;

/**
 * Task represents the model behind the search form about `app\modules\pms\models\Task`.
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
                    'project_id',
                    'type_id',
                    'state_id',
                    'platform_id',
                    'test_request_id',
                    'duplicate_id',
                    'priority_id',
                    'estimated_time',
                    'actual_time',
                    'assign_to_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'title',
                    'description',
                    'conclusion',
                    'start_date',
                    'end_date',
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
        $query = TaskModel::find()->alias('t')
            ->joinWith('project as p')
            ->joinWith('createdBy as u')
            ->joinWith('assignTo as a');
        
        if (! User::isAdmin()) {
            $query->andWhere([
                'in',
                't.project_id',
                $this->isUserInTeam()
            ]);
        }
        if (empty($this->state_id)) {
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
            't.project_id' => $this->project_id,
            't.type_id' => $this->type_id,
            't.state_id' => $this->state_id,
            't.platform_id' => $this->platform_id,
            't.test_request_id' => $this->test_request_id,
            't.duplicate_id' => $this->duplicate_id,
            't.priority_id' => $this->priority_id,
            't.estimated_time' => $this->estimated_time,
            't.actual_time' => $this->actual_time,
            't.assign_to_id' => $this->assign_to_id,
            't.created_by_id' => $this->created_by_id
        ]);
        
        $query->andFilterWhere([
            'like',
            'id',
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
