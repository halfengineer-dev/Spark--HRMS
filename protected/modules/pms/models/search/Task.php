<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\pms\models\search;

use app\models\User;
use app\modules\pms\models\Task as TaskModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;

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
                    'state_id',
                    'platform_id',
                    'test_request_id',
                    'duplicate_id',
                    'estimated_time',
                    'actual_time',
                ],
                'integer'
            ],
            [
                [
                    'created_by_id',
                    'assign_to_id',
                    'type_id',
                    'priority_id',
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
            ->joinWith('assignTo as a')
            ->joinWith('type as tp');

           if (empty($this->project_id) && ! \Yii::$app->user->identity->hasRank("100000") &&  ! \Yii::$app->user->identity->hasRank("5000") && !User::hasDepartment("QA")){
                $query->andWhere([
                    'assign_to_id'=>
                    \Yii::$app->user->id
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
                    TaskModel::STATE_HOLD,
                    TaskModel::STATE_FIXED,
                    TaskModel::STATE_CLOSED
                ]
            ]);
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'state_id' => SORT_ASC
                ]
            ]
        ]);
        if (! ($this->load($params) && $this->validate())) {

            return $dataProvider;
        }

        $query->andFilterWhere([
            't.state_id' => $this->state_id,
            't.platform_id' => $this->platform_id,
            't.test_request_id' => $this->test_request_id,
            't.duplicate_id' => $this->duplicate_id,
            't.priority_id' => $this->priority_id,
            't.estimated_time' => $this->estimated_time,
            't.actual_time' => $this->actual_time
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
            'tp.title',
            $this->type_id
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
            ->
        andFilterWhere([
            'like',
            'u.full_name',
            $this->created_by_id
        ])
            ->andFilterWhere([
            'like',
            'a.full_name',
            $this->assign_to_id
        ])
            ->andFilterWhere([
            'like',
            't.created_on',
            $this->created_on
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
