<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\pms\models\search;

use app\modules\pms\models\Milestone as MilestoneModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\User;

/**
 * Milestone represents the model behind the search form about `app\modules\pms\models\Milestone`.
 */
class Milestone extends MilestoneModel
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
                    'estimated_time',
                    'currency_type_id',
                    'amount',
                    'code',
                    'is_extended',
                    'is_funded'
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
                    'code',
                    'title',
                    'description',
                    'planned_start_date',
                    'planned_end_date',
                    'actual_start_date',
                    'actual_end_date',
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
        $query = MilestoneModel::find()->alias('m')
            ->joinWith('project as p')
            ->joinWith('currency as c')
            ->joinWith('createdBy as cb');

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
            'm.state_id' => $this->state_id,
            'm.type_id' => $this->type_id,
            'm.code' => $this->code,
            'm.estimated_time' => $this->estimated_time,
            'm.is_extended' => $this->is_extended,
            'm.is_funded' => $this->is_funded
        ]);

        $query->andFilterWhere([
            'like',
            'm.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'm.title',
            $this->title
        ])
            ->andFilterWhere([
            'like',
            'm.amount',
            $this->amount
        ])
            ->andFilterWhere([
            'like',
            'c.name',
            $this->currency_type_id
        ])
            ->andFilterWhere([
            'like',
            'm.planned_start_date',
            $this->planned_start_date
        ])
            ->andFilterWhere([
            'like',
            'm.planned_end_date',
            $this->planned_end_date
        ])
            ->andFilterWhere([
            'like',
            'm.actual_start_date',
            $this->actual_start_date
        ])
            ->andFilterWhere([
            'like',
            'm.actual_end_date',
            $this->actual_end_date
        ])
            ->andFilterWhere([
            'like',
            'cb.full_name',
            $this->created_by_id
        ])
            ->andFilterWhere([
            'like',
            'm.created_on',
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

    public function showAmount()
    {
        $hideCost = \Yii::$app->session->get('hide-cost', 0);
        if (User::hasRankGreaterThan(9000) && ! $hideCost) {
            if (isset($this->project)) {
                return $this->project->track_budget;
            }
            return true;
        }
        return false;
    }
}
