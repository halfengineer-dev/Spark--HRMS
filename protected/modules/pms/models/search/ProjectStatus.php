<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\pms\models\search;

use app\modules\pms\models\ProjectStatus as ProjectStatusModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * ProjectStatus represents the model behind the search form about `app\modules\pms\models\ProjectStatus`.
 */
class ProjectStatus extends ProjectStatusModel
{

    public $department_id;

    public $manager_id;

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
                    'work_time',
                    'state_id',
                    'type_id',
                    'department_id',
                    'manager_id'
                ],
                'integer'
            ],
            [
                [
                    'created_by_id'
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
                    'date',
                    'release_info',
                    'work_done',
                    'work_pending',
                    'rate',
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
        $query = ProjectStatusModel::find()->alias('t')
            ->joinWith('project as p')
            ->joinWith('createdBy as c');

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
            't.work_time' => $this->work_time,
            't.state_id' => $this->state_id,
            't.type_id' => $this->type_id,
            'c.type_id' => $this->department_id,
            'p.manager_id' => $this->manager_id
        ]);

        $query->andFilterWhere([
            'like',
            't.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            't.date',
            $this->date
        ])
            ->andFilterWhere([
            'like',
            't.release_info',
            $this->release_info
        ])
            ->andFilterWhere([
            'like',
            't.work_done',
            $this->work_done
        ])
            ->andFilterWhere([
            'like',
            't.work_pending',
            $this->work_pending
        ])
            ->andFilterWhere([
            'like',
            't.rate',
            $this->rate
        ])
            ->andFilterWhere([
            'like',
            't.created_on',
            $this->created_on
        ])
            ->andFilterWhere([
            'like',
            't.updated_on',
            $this->updated_on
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
        $query->andFilterWhere([
            'like',
            'c.full_name',
            $this->created_by_id
        ]);
        return $dataProvider;
    }
}
