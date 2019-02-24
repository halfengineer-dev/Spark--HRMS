<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\pms\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\pms\models\Milestone as MilestoneModel;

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
                    'project_id',
                    'state_id',
                    'currency_type',
                    'amount',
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
        $query = MilestoneModel::find();
        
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
            'project_id' => $this->project_id,
            'state_id' => $this->state_id,
            'currency_type' => $this->currency_type,
            'amount' => $this->amount,
            'created_by_id' => $this->created_by_id
        ]);
        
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
            'created_on',
            $this->created_on
        ]);
        
        return $dataProvider;
    }
}
