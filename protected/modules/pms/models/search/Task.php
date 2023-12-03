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
                    'type_id',
                    'state_id',
                    'platform_id',
                    'test_request_id',
                    'duplicate_id',
                    'estimated_time',
                    'actual_time'
                ],
                'integer'
            ],
            [
                [
                    'created_by_id',
                    'assign_to_id',
                    'responsible_user_id',
                    'priority_id'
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
                    'planned_start_date',
                    'planned_end_date',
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
    public function search($params, $filter = false)
    {
        $query = TaskModel::find()->alias('t')
            ->joinWith('project as p')
            ->joinWith('createdBy as u')
            ->joinWith('assignTo as a')
            ->joinWith('responsibleUser as ru');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'state_id' => SORT_ASC,
                    'id' => SORT_DESC
                ]
            ]
        ]);
        $query->andFilterWhere([
            'like',
            'p.company_id',
            \Yii::$app->user->company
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
            't.type_id',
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
            ->andFilterWhere([
            'like',
            'u.full_name',
            $this->created_by_id
        ])
            ->andFilterWhere([
            'like',
            't.planned_end_date',
            $this->planned_end_date
        ])
            ->andFilterWhere([
            'like',
            't.end_date',
            $this->end_date
        ])
            ->andFilterWhere([
            'like',
            't.created_on',
            $this->created_on
        ]);
        if (is_numeric($this->assign_to_id)) {
            $query->andFilterWhere([
                't.assign_to_id' => $this->assign_to_id
            ]);
        } else {
            $query->andFilterWhere([
                'like',
                'a.full_name',
                $this->assign_to_id
            ]);
        }
        if (is_numeric($this->responsible_user_id)) {
            $query->andFilterWhere([
                't.responsible_user_id' => $this->responsible_user_id
            ]);
        } else {
            $query->andFilterWhere([
                'like',
                'ru.full_name',
                $this->responsible_user_id
            ]);
        }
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

        if ($filter) {

            $query->andWhere($this->filterTitle());
           // $query->limit(20);
        } else {
            $query->andFilterWhere([
                'like',
                't.title',
                $this->title
            ]);
        }
        return $dataProvider;
    }

    public function filterTitle()
    {
        $aCommonWords = [
            'the',
            'to',
            'in',
            'have',
            'with',
            'that',
            'Implement',
            'Work',
            'on',
            'Updation',
            'Resolve',
            'Create',
            'test',
            'this',
            'by',
            'task',
            'and',
            'please',
            'perform'
        ];
        $title = str_ireplace($aCommonWords, ' ', $this->title);
        $title = preg_replace('/\s+/', ' ', $title);
        $titleKeywords = explode(' ', $title);
        $titleKeywords = array_filter($titleKeywords, 'trim');
        $titleKeywords[] = $this->title;
        $list = [
            'OR'
        ];
        foreach ($titleKeywords as $q) {
            $list[] = [
                'like',
                't.title',
                $q
            ];
        }

        return $list;
    }
}
