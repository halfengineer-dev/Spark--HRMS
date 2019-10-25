<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\review\models\search;

use app\modules\review\models\MonthlyFeedback as MonthlyFeedbackModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * MonthlyFeedback represents the model behind the search form about `app\modules\review\models\MonthlyFeedback`.
 */
class MonthlyFeedback extends MonthlyFeedbackModel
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
                    'skill',
                    'hardwork',
                    'performance',
                    'overall_rating',
                    'state_id',
                    'type_id'
                ],
                'integer'
            ],
            [
                [
                    'user_id',
                    'department_id',
                    'created_by_id'
                ],
                'string'
            ],
            [
                [
                    'comment',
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
        $query = MonthlyFeedbackModel::find()->alias('m')
            ->joinWith('user as u')
            ->joinWith('department as d')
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
            'm.skill' => $this->skill,
            'm.hardwork' => $this->hardwork,
            'm.performance' => $this->performance,
            'm.overall_rating' => $this->overall_rating,
            'm.state_id' => $this->state_id,
            'm.type_id' => $this->type_id
        ]);

        $query->andFilterWhere([
            'like',
            'm.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'm.comment',
            $this->comment
        ])
            ->andFilterWhere([
            'like',
            'm.created_on',
            $this->created_on
        ])
            ->andFilterWhere([
            'like',
            'u.full_name',
            $this->user_id
        ])
            ->andFilterWhere([
            'like',
            'd.title',
            $this->department_id
        ])
            ->andFilterWhere([
            'like',
            'cb.full_name',
            $this->created_by_id
        ]);

        return $dataProvider;
    }
}
