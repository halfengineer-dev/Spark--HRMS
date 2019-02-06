<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\models\search;

use app\models\ProjectMilestone as ProjectMilestoneModel;
use app\models\User;
use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * ProjectMilestone represents the model behind the search form about `app\models\ProjectMilestone`.
 */
class ProjectMilestone extends ProjectMilestoneModel
{

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [
                [
                    'id',
                    'amount',
                    'state_id',
                    'type_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'title',
                    'description',
                    'planned_start_date',
                    'planned_end_date',
                    'actual_start_date',
                    'actual_end_date',
                    'avg_rate',
                    'total_time',
                    'created_on',
                    'updated_on',
                    'project_id',
                    'currency_id'
                ],
                'safe'
            ]
        ];
    }

    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (! isset($this->created_on))
                $this->created_on = date('Y-m-d H:i:s');
            if (! isset($this->updated_on))
                $this->updated_on = date('Y-m-d H:i:s');
            if (! isset($this->created_by_id))
                $this->created_by_id = Yii::$app->user->id;
        } else {
            $this->updated_on = date('Y-m-d H:i:s');
        }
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
        $query = ProjectMilestoneModel::find()->alias('t')
            ->joinWith('project as p')
            ->joinWith('currency as c');
        if (! User::isAdmin()) {
            $query->andWhere([
                'in',
                'project_id',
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
            't.amount' => $this->amount,
            't.state_id' => $this->state_id,
            't.type_id' => $this->type_id,
            't.actual_start_date' => $this->actual_start_date,
            't.actual_end_date' => $this->actual_end_date,
            't.created_on' => $this->created_on
        ]);
        
        $query->andFilterWhere([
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
            'p.title',
            $this->project_id
        ])
            ->andFilterWhere([
            'like',
            'c.name',
            $this->currency_id
        ])
            ->andFilterWhere([
            'like',
            't.planned_start_date',
            $this->planned_start_date
        ])
            ->andFilterWhere([
            'like',
            't.planned_end_date',
            $this->planned_end_date
        ]);
        return $dataProvider;
    }
}
